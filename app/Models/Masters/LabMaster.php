<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabMaster extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * The prefix is handled globally, so we don't add it here.
     */
    protected $table = 'lab_masters';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'lab_name',
        'lab_id',
        'lab_short_name',
        'state',
        'district',
        'tehsil',
        'address',
        'city_town_village',
        'pin_code',
        'gst_number',
        'pan_number',
        'lab_logo_path',
        'nabl_certificate_number',
        'nabl_issue_date',
        'nabl_valid_upto',
        'nabl_certificate_path',
        'status',
    ];
}
