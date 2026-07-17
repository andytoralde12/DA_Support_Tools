<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpsRfiChange extends Model
{
    protected $connection  = 'sqlsrv_da';
    protected $table       = 'tblIPApl_Master';
    protected $primaryKey  = 'IPNo';
    public    $incrementing = false;
    protected $keyType     = 'string';
    public    $timestamps  = false;

    protected $fillable = [
        'Status',
        'CSW',
        'FDest',
        'Tport',
        'CPCOTaggedBy',
        'CPCOTaggedDate',
    ];

    protected function casts(): array
    {
        return [
            'CPCOTaggedDate' => 'datetime',
        ];
    }
}
