<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $table = 'states';

    protected $fillable = ['name', 'code', 'type', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 1);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
