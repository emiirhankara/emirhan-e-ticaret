<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;

class Category extends Model
{
  

    protected $fillable = ['name', 'slug', 'parent_id', 'type', 'category_description', 'status'];

    protected $appends = ['first_page'];

    public static function boot()
    {
        parent::boot();

        static::saving(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function pages()
    {
        return $this->hasMany(Page::class);
    }

    /**
     * Kategori ile ilişkili ilk sayfayı döndürür (JSON'a otomatik eklenir).
     */
    public function getFirstPageAttribute()
    {
        if ($this->relationLoaded('pages')) {
            return $this->pages->first();
        }
        return null;
    }
}
