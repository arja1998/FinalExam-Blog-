<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'body',
    ];

    /**
     * Post belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Post belongs to Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
