<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'price',
        'detail',
        'color',
        'catid',
        'img',
    ];

    protected $casts = [
        'color' => 'array',
    ];

    public function menus()
    {
        return $this->belongsTo(Menu::class, 'catid', 'catid');
    }
}