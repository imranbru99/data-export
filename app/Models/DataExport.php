<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataExport extends Model
{
    protected $table = 'data_exports';

    protected $fillable = ['set_name', 'format', 'ran_on', 'who'];

    protected $casts = ['ran_on' => 'date'];
}
