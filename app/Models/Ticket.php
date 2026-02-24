<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    protected $fillable = [
        'reservation_id',
        'numero_billet',
        'issued_at',
        'pdf_path',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Générer un numéro de billet unique
     * Correction : créer un numéro distinct de la référence de réservation
     */
    public static function generateNumeroBillet(): string
    {
        do {
            // Format : TKT + 8 caractères alphanumériques
            $numero = 'TKT' . strtoupper(Str::random(8));
        } while (self::where('numero_billet', $numero)->exists());

        return $numero;
    }
}
