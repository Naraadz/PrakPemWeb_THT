<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Comment;

class Ticket extends Model
{
     protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'location',
        'image_path',
        'status'
    ];

        public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
