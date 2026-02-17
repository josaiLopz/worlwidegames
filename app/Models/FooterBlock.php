<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterBlock extends Model
{
    //
    protected $table = 'footer_blocks'; 

    protected $fillable = ['content', 'styles', 'order', 'is_active'];

    protected $casts = [
        'content' => 'array',
        'styles'  => 'array',
    ];
}
