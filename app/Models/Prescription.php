<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
class Prescription extends Model
{
     protected $table = 'prescriptions';

     protected $fillable = [
        'content'
    ];

    public function Customer()
    {
        return $this->hasOne(Customer::class,'id','user_id');
    }
}
