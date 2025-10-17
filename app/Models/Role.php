<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{


    protected $guarded = [''];

    // Constante pour les rôles valides
    const ROLES = ['admin', 'etudiant', 'tuteur'];

}
