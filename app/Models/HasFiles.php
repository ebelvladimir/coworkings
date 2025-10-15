<?php

namespace App\Models;

trait HasFiles
{
    public function files()
    {
        return $this->morphToMany(File::class, 'fileable', 'fileables')->withPivot(['type']);
    }
}
