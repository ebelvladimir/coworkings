<?php

namespace App\Models\Coworkings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $key
 * @property mixed $name
 * @property mixed $description
 * @property mixed $type
 * @property false|mixed|string $variants
 */
class CoworkingProperty extends Model
{
    use HasFactory;
}
