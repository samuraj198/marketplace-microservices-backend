<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['attribute_id', 'value'])]
// Значения атрибутов
class AttributeValue extends Model
{
    use HasFactory;
}
