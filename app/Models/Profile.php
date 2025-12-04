<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'full_name', 'headline', 'bio', 'photo',
        'job_title', 'location', 'email', 'phone'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

