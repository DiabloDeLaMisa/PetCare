<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    // Поля, которые можно заполнять
    protected $fillable = [
        'user_id', 
        'name', 
        'species', 
        'breed', 
        'birth_date', 
        'weight', 
        'color', 
        'is_sterilized', 
        'image'
    ];

    // Приведение типов
    protected $casts = [
        'birth_date' => 'date',
        'is_sterilized' => 'boolean',
    ];

    // Связи
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class);
    }

    public function careSchedules()
    {
        return $this->hasMany(CareSchedule::class);
    }
}