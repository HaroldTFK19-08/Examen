<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trucker extends Model
{
    use HasFactory;
    public function truck(){
        return $this->belongsTo(Truck::class);
    }
    public function packages(){
        return $this->hasMany(Package::class);
    }
    protected $fillable = [
        'name',
        'cellphone',
        'poblacion',
        'salario',
        'truck_id',
    ];
    public $timestamps = false;
}
