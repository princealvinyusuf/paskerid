<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlinikPemberiKerjaSubmission extends Model
{
    protected $fillable = [
        'company_name',
        'company_sector_code',
        'company_sector_name',
        'company_location',
        'company_pic',
        'pic_whatsapp',
        'company_challenges',
    ];
}
