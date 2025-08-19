<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class YearMaster extends Model
{
    protected $table = 'seed_lims_year_masters';

    protected $fillable = [
        'year',
        'status',
    ];
}
