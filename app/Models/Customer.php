<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Prescription;
class Customer extends Model
{
    protected $table = 'tg_users';

    protected $fillable = [
        'telegram_id',
        'full_name',
        'phone',
        'email'
    ];

   public function presc()
    {
        return $this->hasMany(Prescription::class,'id','user_id');
    }
}
