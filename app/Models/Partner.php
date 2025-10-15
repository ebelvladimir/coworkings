<?php

namespace App\Models;

use App\Models\Coworkings\AdditionalService;
use App\Models\Coworkings\Coworking;
use App\Models\Coworkings\Tariff;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $id
 * @method static find(mixed $input)
 */
class Partner extends Model
{
    use HasFactory;

    public function coworkings()
    {
        return $this->hasMany(Coworking::class);
    }
    public function tariffs()
    {
        return $this->hasMany(Tariff::class);
    }
    public function additionalServices()
    {
        return $this->hasMany(AdditionalService::class);
    }

}
