<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class resume extends Model
{
        protected $table = 'resumes';

    protected $primaryKey = 'id_resume';

    protected $guarded = ['id_resume'];

    protected $keyType = 'int';
}
