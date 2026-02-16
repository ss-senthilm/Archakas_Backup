<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Serviceprovider extends Model
{
    //
    use HasFactory;

    public const ALLOWED_PROVIDERS = [
        'sivachariyar',
        'iyengar',
        'saurashtra brahmin',
        'other brahmin',
        'general users',
        'temple workers'
    ];


    protected $guarded = ['id', 'created_at', 'updated_at'];

    
    public function provider() {
        return $this->belongsTo(User::class);
    }

    public function created_by() {
        return $this->belongsTo(User::class);
    }

    public function updated_by() {
        return $this->belongsTo(User::class);
    }

}
