<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
    'user_id',
    'date',
    'check_in',
    'check_out',
    'status',
];

// কোন ইউজারের হাজিরা তা সহজে জানার জন্য রিলেশন
public function user()
{
    return $this->belongsTo(User::class);
}
}
