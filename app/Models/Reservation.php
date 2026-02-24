<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/**
 * Modèle Reservation
 * 
 * Représente une réservation de vol effectuée par un utilisateur.
 * Gère les relations avec les utilisateurs, les vols, les sièges, les paiements et les billets.
 */
class Reservation extends Model
{
    use HasFactory;

    // Constantes de statut de réservation
    const STATUS_PENDING = 'pending';      // En attente de confirmation de paiement
    const STATUS_CONFIRMED = 'confirmed';  // Confirmée et payée
    const STATUS_CANCELLED = 'cancelled';  // Annulée

    /**
     * Attributs assignables en masse
     * 
     * Les champs qui peuvent être remplis en une seule opération.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'flight_id',
        'user_id',
        'booking_reference',
        'status',
        'total_amount',
        'passenger_details',
        'passenger_first_name',
        'passenger_last_name',
        'passenger_phone',
        'passenger_email',
        'booking_date',
    ];

    /**
     * Attributs avec conversion de type
     * 
     * Définit les conversions de type automatiques pour les attributs.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
        'passenger_details' => 'array',
        'booking_date' => 'datetime',
    ];

    /**
     * Récupère l'utilisateur propriétaire de la réservation
     * 
     * Relation : une réservation appartient à un utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Récupère le vol associé à la réservation
     * 
     * Relation : une réservation appartient à un vol
     */
    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    /**
     * Récupère les sièges réservés
     * 
     * Relation : une réservation peut avoir plusieurs sièges
     */
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    /**
     * Récupère le paiement associé à la réservation
     * 
     * Relation : une réservation a un paiement unique
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Récupère le billet associé à la réservation
     * 
     * Relation : une réservation a un billet unique (généré après confirmation)
     */
    public function ticket(): HasOne
    {
        return $this->hasOne(Ticket::class);
    }

    /**
     * Récupère le nom complet du passager
     * 
     * @return string Le nom complet ou 'Passager Inconnu' si vide
     */
    public function getFullPassengerName(): string
    {
        return trim($this->passenger_first_name . ' ' . $this->passenger_last_name) ?: 'Passager Inconnu';
    }

    /**
     * SCOPES - Requêtes filtrées réutilisables
     */

    /**
     * Filtre les réservations en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Filtre les réservations confirmées
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Filtre les réservations d'un utilisateur spécifique
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * MÉTHODES UTILITAIRES
     * 
     * Méthodes pour gérer le cycle de vie et les actions sur une réservation
     */

    /**
     * Génère un numéro de réservation unique
     * 
     * Crée une référence aléatoire et garantit son unicité en base de données
     * 
     * @return string La référence de réservation générée (ex: ABC123456)
     */
    public static function generateBookingReference(): string
    {
        do {
            $reference = strtoupper(Str::random(6) . rand(100, 999));
        } while (self::where('booking_reference', $reference)->exists());

        return $reference;
    }

    /**
     * Confirme la réservation
     * 
     * Change le statut de la réservation à 'confirmée' après paiement réussi
     */
    public function confirm(): void
    {
        $this->update(['status' => self::STATUS_CONFIRMED]);
    }

    /**
     * Annule la réservation et libère toutes les ressources associées
     * 
     * - Change le statut à 'annulée'
     * - Libère les sièges réservés
     * - Remet à jour le nombre de sièges disponibles du vol
     */
    public function cancel(): void
    {
        // Compter les sièges AVANT de les libérer (sinon la relation retournera 0)
        $seatsCount = $this->seats()->count();

        $this->update(['status' => self::STATUS_CANCELLED]);

        // Libère tous les sièges associés à cette réservation
        $this->seats()->update([
            'status' => 'available',
            'reservation_id' => null,
            'selected_at' => null,
            'selected_by' => null,
        ]);

        // Réincrémente les sièges disponibles du vol (protection contre la surréservation)
        $this->flight->incrementSeats($seatsCount);
    }

    /**
     * Vérifie si la réservation peut être modifiée
     * 
     * Les conditions : le statut doit être 'en attente' et le vol doit être dans le futur
     * 
     * @return bool true si modification possible, false sinon
     */
    public function canBeModified(): bool
    {
        return in_array($this->status, ['pending']) &&
               $this->flight->departure_time->isFuture();
    }

    /**
     * Vérifie si la réservation peut être annulée
     * 
     * Les conditions : le statut doit être 'en attente' ou 'confirmée' et le vol doit être dans le futur
     * 
     * @return bool true si annulation possible, false sinon
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']) &&
               $this->flight->departure_time->isFuture();
    }
}
