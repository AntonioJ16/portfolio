<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    // read_at no se rellena desde el formulario
    protected $fillable = ['name', 'email', 'subject', 'message'];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }
}
