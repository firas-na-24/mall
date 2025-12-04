<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entity extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_type', 'name', 'phone', 'email', 'password',
        'role', 'floor_number', 'description', 'slug', 'is_active'
    ];
}
