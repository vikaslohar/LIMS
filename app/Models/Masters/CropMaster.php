<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class CropMaster extends Model
{
    protected $table = 'seed_lims_crop_masters';

    protected $fillable = [
        'crop_common_name',
        'crop_botanical_name',
        'crop_family',
        'crop_group',
        'crop_type',
        'nabl_scope',
        'status',
    ];
}
