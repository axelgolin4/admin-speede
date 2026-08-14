<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $table = 'VENDOR';

    protected $primaryKey = 'VENDORID';

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'Last_Modified_Date' => 'datetime',
        'VENDOR_STATUS' => 'integer',
    ];
}