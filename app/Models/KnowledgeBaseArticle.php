<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KnowledgeBaseArticle extends Model
{
    use \App\Traits\Searchable;

    protected $searchable = ['title', 'content', 'category'];
    protected $fillable = ['hotel_id', 'title', 'slug', 'content', 'category', 'sort_order', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\HotelScope);

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
