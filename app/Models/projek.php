<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class projek extends Model
{
            protected $table = 'projeks';

    protected $primaryKey = 'id_projek';

    protected $guarded = ['id_projek'];

    protected $keyType = 'int';
}
