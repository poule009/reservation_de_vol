<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Payment
 * Représente un paiement effectué pour une réservation de vol.
 * Gère les transactions, les montants et les détails de paiement (Stripe, etc.).
 */
class Payment extends Model
{
    /**
     * Attributs assignables en masse
     * Les champs qui peuvent être remplis en une seule opération.
     * @var array<int, string>
     */
    protected $fillable = [
        'reservation_id',
        'user_id',
        'transaction_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'payment_details',
        'paid_at',
    ];

    /**
     * Attributs avec conversion de type
     * 
     * Définit les conversions de type automatiques pour les attributs.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
        'paid_at' => 'datetime',
    ];

    /**
     * Récupère la réservation associée au paiement
     * 
     * Relation : un paiement appartient à une réservation
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Récupère l'utilisateur qui a effectué le paiement
     * 
     * Relation : un paiement appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vérifie si le paiement est complété
     * 
     * @return bool true si le statut du paiement est 'completed', false sinon
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
