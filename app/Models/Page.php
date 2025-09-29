<?php

namespace App\Models;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    //
    protected $casts = [
    'is_active' => 'boolean',
];
        protected $fillable = ['title', 'icon','slug','custom_url', 'is_active', 'order'];
        protected static function boot()
{
    parent::boot();

    static::creating(function ($page) {
        // Si no tiene slug, generarlo automáticamente del título
        if (empty($page->slug)) {
            $page->slug = Str::slug($page->title);
        }
    });
}

public function contentBlocks()
{
    return $this->hasMany(ContentBlock::class)->orderBy('order');
}

}
