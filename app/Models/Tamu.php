<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table ='tamu_';

    protected $fillable =['namatm', 'nokamar', 'tgli', 'tglo', 'status'];
}
