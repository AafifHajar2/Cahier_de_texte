<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CahierTexte extends Model
{
    use HasFactory;

    protected $fillable = [
        'professeur_id',
        'module_id',
        'groupe_id',
        'date',
        'type_session',
        'contenu',
        'remarques',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function professeur()
    {
        return $this->belongsTo(Professeur::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }
}

