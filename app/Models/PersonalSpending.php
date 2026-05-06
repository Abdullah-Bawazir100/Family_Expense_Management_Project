<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalSpending extends Model
{
    protected $table = 'personal_spending'; // ← هنا نحدد الاسم الموجود في DB
    protected $fillable = ['user_id', 'description', 'amount', 'date'];
    protected $casts = [
        'date' => 'date', // ← هذا يحول العمود تلقائيًا إلى Carbon
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
