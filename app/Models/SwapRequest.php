<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SwapRequest extends Model
{
    use HasFactory;
    protected $table = 'swaprequests';

    protected $fillable =
    [
        'requester_productid',
        'requested_productid',
        'price',
        'state'
    ];
}
