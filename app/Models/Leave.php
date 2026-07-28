<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    protected $fillable = [
        'user_id',
        'leave_type',
        'start_date',
        'end_date',
        'reason',
        'status',
    ];

    // কোন ইউজার আবেদন করেছে তার রিলেশন
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}