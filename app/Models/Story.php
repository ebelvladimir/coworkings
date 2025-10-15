<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $title
 * @property mixed $content
 * @property mixed $id
 */
class Story extends Model
{
    use HasFactory, HasFiles;

    public function getStoryAttribute()
    {
        return $this->files()->wherePivot('type', 'story')->latest()->first();
    }


}
