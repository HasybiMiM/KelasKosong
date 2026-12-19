<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleException extends Model
{
    protected $guarded = [];

    protected $casts = ['tanggal' => 'date'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
