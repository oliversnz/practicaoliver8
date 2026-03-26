<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['folio', 'cliente', 'total', 'items', 'pdf_url'];

    protected $casts = [
        'items' => 'array',
    ];
}
