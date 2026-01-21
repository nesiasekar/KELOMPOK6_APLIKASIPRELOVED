<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationProof extends Model
{
    protected $fillable = [
        'admin_id', 
        'proof_image', 
        'month_period', 
        'notes'
    ];
}