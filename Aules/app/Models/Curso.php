<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Curso extends Model
{
    protected $fillable = ['codigo', 'nombre', 'horas', 'profesor_id'];

    public function profesor(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function alumnos(): BelongsToMany {
        return $this->belongsToMany(User::class);
    }
}
