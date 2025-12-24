<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rfid extends Model
{
    protected $table = 'r_f_i_d_s';

    public $timestamps = false;

    protected $fillable = ['rfid_tag', 'name'];

}
