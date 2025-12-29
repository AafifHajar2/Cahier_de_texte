<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'matiere_id',
    ];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function professeurs()
    {
        return $this->belongsToMany(Professeur::class, 'professeur_module');
    }

    public function cahiersTexte()
    {
        return $this->hasMany(CahierTexte::class);
    }
}

