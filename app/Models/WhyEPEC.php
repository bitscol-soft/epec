<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhyEPEC extends Model
{
    use HasFactory;
    
    protected $table ='why_e_p_e_c_s';
    protected $fillable =['title','icon','url'];
}
