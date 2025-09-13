<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $guarded = ['id'];
    // protected $fillable = [
    //     'category_id',
    //     'title',
    //     'slug',
    //     'sku',
    //     'featured_img',
    //     'gall_img',
    //     'price',
    //     'selling_price',
    //     'short_details',
    //     'long_details',
    //     'additional_info',
    // ];
    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
