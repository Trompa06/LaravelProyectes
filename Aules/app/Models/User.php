<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Model
{
    protected $fillable = ['name', 'email', 'password', 'rol', 'must_change_password', 'last_login_at'];

    public function cursos(): BelongsToMany
    {
        return $this->belongsToMany(Curso::class);
    }
}