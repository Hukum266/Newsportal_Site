<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class advertise extends Model
{
    protected $fillable = ['banner', 'redirect_url', 'status', 'company_name', 'contact_no'];
}
