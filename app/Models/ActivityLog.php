<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'action',
        'table_name',
        'original_record_id',
        'record_id',
        'old_values',
        'new_values'
    ];
}
