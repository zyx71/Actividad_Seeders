<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Universe extends Model
{
    use HasFactory;

    protected $fillable = ['universe', 'company', 'age'];

    public function characters()
    {
        return $this->hasMany(Character::class, 'id_universe');
    }
}

