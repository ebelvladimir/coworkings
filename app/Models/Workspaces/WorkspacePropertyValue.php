<?php

namespace App\Models\Workspaces;

use App\Models\Coworkings\CoworkingProperty;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkspacePropertyValue extends Model
{
    use HasFactory;
    protected $fillable = [
        'key',
        'property_id',
        'workspace_id',
        'value'
    ];

    public function property()
    {
        return $this->belongsTo(WorkspaceProperty::class, 'property_id', 'id')->select(['id', 'name']);
    }
    public function fullProperty()
    {
        return $this->belongsTo(WorkspaceProperty::class, 'property_id', 'id');
    }


}
