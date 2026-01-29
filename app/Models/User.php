<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Task;

class User extends Authenticatable
{
    // Traits per a autenticació, factories, tokens i notificacions
    use HasApiTokens, HasFactory, Notifiable;

    // Camps que es poden emplenar massivament (mass assignment)
    protected $fillable = [
        'name',      // Nom de l'usuari
        'email',     // Email de l'usuari
        'password',  // Contrasenya (es guardarà hasheada)
    ];

    // Camps ocults en les respostes JSON (per seguretat)
    protected $hidden = [
        'password',        // No mostrem la contrasenya en les respostes
        'remember_token',  // Token de "recorda'm"
    ];

    // Conversió automàtica de tipus de dades
    protected $casts = [
        'email_verified_at' => 'datetime',  // Convertim la data a DateTime
        'password' => 'hashed',             // La contrasenya es hasheja automàticament
    ]; 

    /**
     * Relació: Un usuari té moltes tasques
     * Retorna totes les tasques associades a aquest usuari
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
