<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Adicione esta linha para permitir salvar o título e o status
    protected $fillable = ['title', 'is_completed'];
}