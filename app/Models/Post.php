<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Comment; //Très utile pour pas confondre avec App\Dom\Comment


class Post extends Model
{
    protected $fillable  = [
        'title',
        'content',
        'user_id',
        'is_private',
    ];

    public function user(): BelongsTo{ //cela permet de fair comme un tableau d'association entre UN user et UN post.
        return $this->belongsTo(User::class);
    }

    public function likes(): HasMany{ //fonctionne comme belongsto mais avec plusieur valeurs
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany{
        return $this->hasMany(Comment::class);
    }

    public function tags(): BelongsToMany{
        return $this->belongsToMany(Tag::class);
    }
}
