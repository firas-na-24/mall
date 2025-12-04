<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marketing extends Model
{
    use HasFactory;
    protected $table = 'Marketing';

    protected $fillable = [
        'title', 'image_url', 'redirect_url',
        'position', 'is_active', 'start_date', 'end_date',
        'linked_item_id'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'linked_item_id');
    }
}
