<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletContribution extends Model
{
    protected $fillable = ['user_id', 'amount', 'date'];
    protected $casts = [
        'date' => 'date', // ← هذا يحول العمود تلقائيًا إلى Carbon
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
