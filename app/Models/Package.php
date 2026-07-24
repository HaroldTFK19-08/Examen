<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;
    public function trucker(){
        return $this->belongsTo(Trucker::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function province(){
        return $this->belongsTo(Province::class);
    }
    protected $fillable = [
        'descripcion',
        'direccion',
        'user_id',
        'province_id',
        'trucker_id'
    ];
    public $timestamps = false;
}
