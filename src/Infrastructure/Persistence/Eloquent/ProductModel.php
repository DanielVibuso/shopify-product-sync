<?php

namespace Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent model for products. Infrastructure only; not exposed to Domain or Application.
 */
class ProductModel extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'shopify_id',
        'title',
        'price',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'price' => 'decimal:2',
    ];
}
