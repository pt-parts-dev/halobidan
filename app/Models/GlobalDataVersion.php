<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalDataVersion extends Model
{
    protected $table = 'global_data_versions';

    public $timestamps = false;

    protected $fillable = [
        'key_name',
        'total_items',
        'latest_source_updated_at',
        'version_hash',
        'refreshed_at',
    ];

    protected $casts = [
        'total_items' => 'integer',
        'latest_source_updated_at' => 'datetime',
        'refreshed_at' => 'datetime',
    ];
}

