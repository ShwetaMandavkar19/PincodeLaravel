<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PincodeLatLongIntlApi extends Model
{
    use HasFactory;

     protected $table = 'pincode_lat_long_intl_api';

    public $timestamps = false;

    protected $fillable = [
        'id', 
        'is_extra_charges_applicable', 
        'ca_sort_code', 
        'ca_sort_nom', 
        'pincode', 
        'city',
        'state', 
        'country', 
        'itl_city', 
        'itl_state', 
        'itl_country',
        'country_id',
        'country_code', 
        'mobile_country_code',
        'product_group', 
        'product_type',
        'latitude',
        'longitude',
        'zone',
        'created_date',
        'modified_date',
        'status', 
        'is_deleted',
        'itl_state_code'
    ];
}
