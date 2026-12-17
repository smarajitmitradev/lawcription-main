<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $sub = $user
            ? Subscription::where('user_id', $user->id)
                ->where('plan_name', 'lifetime')
                ->where('status', 'paid')
                ->latest()
                ->first()
            : null;

        $isActive  = (bool) $sub;
        $planName  = $sub->plan_name ?? '';
        $planLabel = $sub ? 'Lifetime' : 'N/A';

        return view('frontend.subscription.index', compact(
            'sub',
            'isActive',
            'planLabel',
            'planName'
        ));
    }

    public function howItWorks()
    {
        return view('frontend.subscription.how-it-works-modal');
    }
}
