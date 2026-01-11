<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class skill extends Model
{
            protected $table = 'skills';

    protected $primaryKey = 'id_skill';

    protected $guarded = ['id_skill'];

    protected $keyType = 'int';
}
