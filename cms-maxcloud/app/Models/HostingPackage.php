<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostingPackage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description', // Ditambahkan
        'price',
        'cpu_cores',
        'memory',
        'storage',
        'bandwidth', // Ditambahkan
    ];
}

