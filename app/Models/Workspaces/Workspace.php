<?php

namespace App\Models\Workspaces;

use App\Models\Coworkings\CoworkingPropertyValue;
use App\Models\Coworkings\Tariff;
use App\Models\File;
use App\Models\HasFiles;
use App\Models\Orders\BookingItem;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * @property mixed $name
 * @property mixed $id
 * @property mixed $description
 * @property mixed|true $is_available
 */
class Workspace extends Model
{
    use HasFactory, HasFiles;

    protected $appends = ['labels'];

    public function tariffs()
    {
        return $this->belongsToMany(Tariff::class, 'workspace_tariffs');
    }

    public function properties()
    {
        return $this->hasMany(WorkspacePropertyValue::class)->with('property');
    }

    public function cover()
    {
        return $this->morphToMany(File::class, 'fileable', 'fileables')->withPivot(['type'])->wherePivot('type', 'cover');
    }

    public function getLabelsAttribute()
    {
        $values = $this->properties()->join('workspace_properties', 'workspace_properties.id', '=', 'workspace_property_values.property_id')
            ->where('workspace_properties.show_as_label', 1)
            ->where('workspace_properties.type', 'boolean')
            ->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(workspace_properties.variants, "$.boolean.true")) = workspace_property_values.value')
            ->select('workspace_property_values.*')
            ->get();

        return $values->map(function (WorkspacePropertyValue $item) {
            return collect([
                'label' => $item->fullProperty->label,
                'icon' => $item->fullProperty->icon,
            ]);
        });
    }

    public function checkTimeIsAvailable(Carbon|string $startDateTime): bool
    {
        // Преобразуем $startDateTime в Carbon, если передана строка
        if (!$startDateTime instanceof Carbon) {
            $startDateTime = is_string($startDateTime) ? Carbon::parse($startDateTime) : null;
            if (!$startDateTime) {
                throw new \Exception('Некорректная дата для проверки доступности.');
            }
        }

        return !BookingItem::where('workspace_id', $this->id)
            ->where('start_datetime', '<=', $startDateTime)
            ->where('end_datetime', '>', $startDateTime)
            ->exists();
    }
}
