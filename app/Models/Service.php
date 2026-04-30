<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'price', 'duration', 'description', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function masters()
    {
        return $this->belongsToMany(Master::class, 'master_service');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
