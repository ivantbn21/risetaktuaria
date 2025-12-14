<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'event_date', 'file_id', 'user_id'];

    protected $casts = ['event_date' => 'datetime'];

    public function file() {
        return $this->belongsTo(File::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
