<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'libelle',
        'description',
        'image',
        'technologies',
        'url',
        'date_realisation'
    ];
}