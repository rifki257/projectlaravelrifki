<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class service extends Model
{
    // inisialisasi tb servcie
    protected $table = 'services';
    // inisialisasi primary key
    protected $primaryKey = 'id_service';

    protected $guarded = ['id_service'];
    public $incrementing = true;
    protected $keyType = 'int';
}
