<?php
// ============================================================
//  app/Models/Favourite.php
//  Modelo Eloquent para la tabla de favoritos (BD propia)
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favourite extends Model
{
    use HasFactory;

    // Campos que se pueden asignar masivamente
    protected $fillable = ['post_id', 'title'];
}
