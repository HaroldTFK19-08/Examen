<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    use HasFactory;
    public function trucker(){
        return $this->hasOne(Trucker::class);
    }
    protected $fillable = [
        'placa',
        'cilindraje',
        'modelo',
    ];
    public $timestamps = false;
}
