<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'path', 'type', 'size', 'tags', 'description', 'is_starred', 'is_trashed', 'folder_id', 'user_id'];

    protected $casts = ['is_starred' => 'boolean', 'is_trashed' => 'boolean'];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
