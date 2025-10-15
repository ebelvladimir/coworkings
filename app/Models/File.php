<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    use HasFactory;

    protected $appends = ['url'];

    public function getUrlAttribute()
    {
        return asset('storage/'.$this->path);
    }

    public static function booted()
    {
        static::deleted(function (File $file){
            Storage::disk('public')->delete($file);
        });
    }
}
