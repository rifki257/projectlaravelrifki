<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kontak extends Model
{
        protected $table = 'kontaks';

    protected $primaryKey = 'id_kontak';

    protected $guarded = ['id_kontak'];

    protected $keyType = 'int';
}
