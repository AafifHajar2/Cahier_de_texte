<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Professeur extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'firstName',
        'lastName',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'professeur_module');
    }

    public function groupes()
    {
        return $this->belongsToMany(Groupe::class, 'professeur_groupe');
    }

    public function cahiersTexte()
    {
        return $this->hasMany(CahierTexte::class);
    }
}

