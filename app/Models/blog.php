<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blog extends Model
{
    protected $table = 'blogs';

    protected $primaryKey = 'id_blog';

    protected $guarded = ['id_blog'];

    protected $keyType = 'int';
}
