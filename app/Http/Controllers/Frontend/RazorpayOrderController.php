<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class RazorpayOrderController extends Controller
{
    private const PRICE  = 2999;                  // rupees, set on the server only
    private const PLAN   = 'lifetime';
    private const EXPIRY = '2099-12-31 23:59:59'; // stands for "lifetime"

    private function getApi()
    {
        return new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );
    }

    public function createOrder()
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Please sign in first.'], 401);
        }

        if ($this->hasLifetime($user->id)) {
            return response()->json(['success' => false, 'message' => 'You already have lifetime access.'], 422);
        }
        // test purpose
        $testIds = array_map('intval', explode(',', (string) config('services.razorpay.test_user_ids')));

        $amount = in_array((int) $user->id, $testIds, true) ? 2 : self::PRICE;
        try {
            $order = $this->getApi()->order->create([
                'receipt'         => 'u' . $user->id . '_' . time(),
                'amount'          => $amount * 100, 
                'currency'        => 'INR',
                'payment_capture' => 1,
                'notes'           => [
                    'type'    => 'one_time',
                    'user_id' => (string) $user->id,
                    'plan'    => self::PLAN,
                ],
            ]);

            return response()->json([
                'success'  => true,
                'order_id' => $order['id'],
                'amount'   => $order['amount'],
                'key'      => config('services.razorpay.key'),
            ]);
        } catch (\Throwable $e) {
            Log::error('createOrder failed', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Could not create order. Please try again.',
            ], 500);
        }
    }

    // Razorpay redirects the browser here after payment
    public function callback(Request $request)
    {
        $paymentId = (string) $request->input('razorpay_payment_id');
        $orderId   = (string) $request->input('razorpay_order_id');
        $signature = (string) $request->input('razorpay_signature');

        // Failed payments post an "error" array instead of the fields above
        if (!$paymentId || !$orderId || !$signature) {
            Log::warning('Payment callback without success fields', ['error' => $request->input('error')]);

            return redirect('/subscription')->with('error', 'Payment was not completed. Please try again.');
        }

        try {
            $this->getApi()->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
            ]);

            $this->processOrder($orderId, $paymentId, $signature);

            return redirect('/subscription')->with('success', 'Lifetime access activated! 🎉 Please log in again to access your premium content.');
        } catch (\Throwable $e) {
            Log::error('Payment callback failed', [
                'payment_id' => $paymentId,
                'order_id'   => $orderId,
                'error'      => $e->getMessage(),
            ]);

            return redirect('/subscription')->with('error', 'Payment verification failed. Contact support with ID: ' . preg_replace('/[^A-Za-z0-9_]/', '', $paymentId));
        }
    }

    // Confirms with Razorpay that the money was received, then activates
    private function processOrder($orderId, $paymentId, $signature = null)
    {
        $api     = $this->getApi();
        $order   = $api->order->fetch($orderId);
        $payment = $api->payment->fetch($paymentId);

        if ($payment['order_id'] !== $orderId) {
            throw new \Exception('Payment does not belong to this order');
        }

        if ($payment['status'] === 'authorized') {
            $payment = $payment->capture(['amount' => $order['amount'], 'currency' => 'INR']);
        }

        if ($payment['status'] !== 'captured') {
            throw new \Exception('Payment not captured. Status: ' . $payment['status']);
        }

        // User and plan come from our own order notes, not from the browser
        $type   = $order->notes['type']    ?? null;
        $userId = $order->notes['user_id'] ?? null;
        $plan   = $order->notes['plan']    ?? null;

        if ($type !== 'one_time' || !$userId || $plan !== self::PLAN) {
            throw new \Exception('Order notes are missing or invalid');
        }

        $this->activate($userId, $payment['amount'] / 100, [
            'razorpay_order_id'   => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature'  => $signature,
        ]);
    }

    private function hasLifetime($userId)
    {
        return Subscription::where('user_id', $userId)
            ->where('plan_name', self::PLAN)
            ->where('status', 'paid')
            ->exists();
    }

    // Safe to call twice: callback and webhook often arrive together
    private function activate($userId, $amount, array $razorpay)
    {
        DB::transaction(function () use ($userId, $amount, $razorpay) {
            // Locking the user row makes parallel requests wait their turn
            $user = User::where('id', $userId)->lockForUpdate()->first();

            if (!$user) {
                throw new \Exception('User not found: ' . $userId);
            }

            if (Subscription::where('razorpay_payment_id', $razorpay['razorpay_payment_id'])->exists()) {
                return;
            }

            Subscription::create(array_merge($razorpay, [
                'user_id'     => $user->id,
                'plan_name'   => self::PLAN,
                'amount'      => $amount,
                'start_date'  => Carbon::now(),
                'expiry_date' => self::EXPIRY,
                'status'      => 'paid',
            ]));

            User::where('id', $user->id)->update([
                'subscription_expiry' => self::EXPIRY,
                'current_plan'        => self::PLAN,
                'is_premium'          => 1,
            ]);

            Log::info('Lifetime access activated', ['user_id' => $user->id]);
        });
    }

    public function webhook(Request $request)
    {
        $signature = (string) $request->header('X-Razorpay-Signature');
        $expected  = hash_hmac('sha256', $request->getContent(), (string) config('services.razorpay.webhook_secret'));

        if (!hash_equals($expected, $signature)) {
            return response('Invalid signature', 400);
        }

        $event = $request->input('event');
        Log::info('Razorpay webhook', ['event' => $event]);

        // Errors here return 500, so Razorpay retries the webhook

        // ── One-time payment (backup if the browser never returns) ──
        if ($event === 'order.paid' && $request->input('payload.order.entity.notes.type') === 'one_time') {
            $this->processOrder(
                $request->input('payload.order.entity.id'),
                $request->input('payload.payment.entity.id')
            );
        }

        // ── Full refund: remove the access that payment gave ──
        if ($event === 'refund.processed') {
            $paid     = $request->input('payload.payment.entity.amount');
            $refunded = $request->input('payload.payment.entity.amount_refunded');

            if ($paid && $refunded >= $paid) {
                $this->revoke($request->input('payload.refund.entity.payment_id'));
            }
        }

        return response('OK', 200);
    }

    private function revoke($paymentId)
    {
        $sub = Subscription::where('razorpay_payment_id', $paymentId)->first();

        if (!$sub || $sub->status === 'refunded') {
            return;
        }

        DB::transaction(function () use ($sub) {
            $sub->update(['status' => 'refunded']);

            // Keep access if the user has another paid lifetime purchase
            if (!$this->hasLifetime($sub->user_id)) {
                User::where('id', $sub->user_id)->update([
                    'subscription_expiry' => Carbon::yesterday(),
                    'is_premium'          => 0,
                ]);
            }
        });
    }
}
