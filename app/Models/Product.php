<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'theme_id', 'category_id',
        'nb_pieces', 'nb_figurines', 'lego_reference',
        'weight', 'pictures', 'state', 'stock',
    ];

    protected $casts = [
        'pictures' => 'array',
        'price' => 'float',
        'weight' => 'float',
    ];

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
