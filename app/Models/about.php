<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class about extends Model
{
    protected $table = 'abouts';

    protected $primaryKey = 'id_about';

    protected $guarded = ['id_about'];

    protected $keyType = 'int';
}
