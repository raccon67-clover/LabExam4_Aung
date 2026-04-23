<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Management;

class Order extends Model
{
    protected $fillable = [
        'quantity',
        'management_id',
    ];

    public function management()
    {
        return $this->belongsTo(Management::class);
    }
}
