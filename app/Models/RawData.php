<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RawData extends Model
{
    use HasFactory;

    // connection name from config/database.php
    protected $connection = 'mysql';

    // table name
    protected $table = 'raw_data_tbl';

    // primary key
    protected $primaryKey = 'id';

    // disable timestamps
    public $timestamps = false;

    protected $fillable = [
        'ww',
        'date',
        'factory',
        'productline',
        'platform',
        'model',
        'package',
        'status_code',
        'machine',
        'sub_code',
        'percentage',
        'hours',
        'occ',
        'ww_percentage'
    ];
}
