<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Article extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'category_id', 'title', 'slug', 'desc', 'img', 'views', 'status', 'publish_date', 'is_carousel'];

    //relasi ke user
    public function User() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function Category() : BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
