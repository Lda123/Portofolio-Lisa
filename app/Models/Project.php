<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'short_desc', 'description',
        'thumbnail', 'category', 'tech_stack',
        'link_demo', 'link_github'
    ];

    public function screenshots()
    {
        return $this->hasMany(ProjectScreenshot::class);
    }
}
