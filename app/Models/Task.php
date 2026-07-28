<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'due_date', 'status'];

    // টাস্কটি কোন ইউজারের
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}