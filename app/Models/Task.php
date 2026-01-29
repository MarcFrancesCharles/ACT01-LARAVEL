<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // Trait per usar factories en aquest model
    use HasFactory;

    // Camps que es poden emplenar massivament amb mass assignment
    // Aquests camps són segurs per a assignació en massa
    protected $fillable = ['title', 'description', 'completed', 'user_id'];

    /**
     * Relació inversa: Una tasca pertany a un usuari
     * Retorna l'usuari propietari d'aquesta tasca
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
