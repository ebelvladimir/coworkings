<?php

namespace App\Models\Coworkings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $key
 * @property mixed $coworking_property_id
 * @property mixed $coworking_id
 * @property mixed $value
 */
class CoworkingPropertyValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'coworking_property_id',
        'coworking_id',
        'value'
    ];

    public function property()
    {
        return $this->belongsTo(CoworkingProperty::class, 'coworking_property_id', 'id')->select(['id', 'name']);
    }
    public function fullProperty()
    {
        return $this->belongsTo(CoworkingProperty::class, 'coworking_property_id', 'id');
    }
}
