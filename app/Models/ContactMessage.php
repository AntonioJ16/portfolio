<?php

namespace App\Models;

use App\Enums\ContactReason;
use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    // read_at no se rellena desde el formulario
    protected $fillable = ['name', 'email', 'reason', 'company', 'subject', 'message', 'consented_at'];

    protected function casts(): array
    {
        return [
            'reason' => ContactReason::class,
            'consented_at' => 'datetime',
            'read_at' => 'datetime',
        ];
    }
}
