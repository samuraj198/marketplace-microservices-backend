<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['category_id', 'attribute_id'])]
// Привязка атрибутов к категории (какие атрибуты можно использовать для определенной категории)
class CategoryAttribute extends Model
{
    use HasFactory;

    protected $table = 'category_attribute';
}
