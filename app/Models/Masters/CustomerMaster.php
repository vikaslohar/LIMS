<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class CustomerMaster extends Model
{
    protected $table = 'seed_lims_customer_masters';

    protected $fillable = [
        'customer_name',
        'customer_short_name',
        'customer_classification',
        'state',
        'district',
        'tehsil',
        'city_town_village',
        'address',
        'pin_code',
        'gst_number',
        'pan',
        'email_id',
        'landline',
        'authorized_person',
        'mobile_number',
        'transaction_type',
        'status',
    ];
}
