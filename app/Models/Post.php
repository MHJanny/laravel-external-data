<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = [
        'external_id',
        'external_user_id',
        'title',
        'body',
        'views',
        'likes',
        'dislikes',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'external_user_id', 'external_id');
    }
}
