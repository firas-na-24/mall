<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Item; // replace 'Item' with your model

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_type', 'name', 'slug', 'description',
        'parent_id', 'store_id', 'price', 'color', 'image_url'
    ];

    // Self relation: parent category
    public function parent()
    {
        return $this->belongsTo(Item::class, 'parent_id');
    }

    // Self relation: products of category
    public function children()
    {
        return $this->hasMany(Item::class, 'parent_id');
    }

    // Marketing ads related to this item
    public function marketingAds()
    {
        return $this->hasMany(Marketing::class, 'linked_item_id');
    }
}
