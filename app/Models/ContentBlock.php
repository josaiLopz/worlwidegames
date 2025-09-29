<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentBlock extends Model
{
    protected $fillable = [
        'page_id',
        'type',
        'content',
        'styles',
        'order',
        'is_active',
    ];

    protected $casts = [
        'content' => 'array',
        'styles' => 'array',
        'is_active' => 'boolean',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
