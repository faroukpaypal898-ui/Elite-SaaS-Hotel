<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory, \App\Traits\Searchable;

    protected $searchable = ['name', 'slug', 'font_family'];

    protected $fillable = [
        'name',
        'slug',
        'primary_color',
        'secondary_color',
        'sidebar_color',
        'font_family',
        'preview_image',
        'is_active',
        'is_premium',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_premium' => 'boolean',
    ];
}
