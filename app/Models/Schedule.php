<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Schedule extends Model
{
    protected $guarded = [];

    protected $casts = ['is_approved' => 'boolean'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function anomalies()
    {
        return $this->hasMany(Anomaly::class);
    }
    public function getNamaHariAttribute(): string
    {
        return [1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu',7=>'Minggu'][$this->hari] ?? '?';
    }
}