<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'slug', 'h1', 'slogan', 'description',
        'icon', 'image', 'url', 'in_menu', 'is_active',
        'sort_order', 'seo_title', 'seo_description', 'seo_keywords'
    ];
    
    protected $casts = [
        'in_menu'   => 'boolean',
        'is_active' => 'boolean',
    ];
}
