<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Canal privé pour les mises à jour de sièges en temps réel
Broadcast::channel('flight.{flightId}', function ($user, $flightId) {
    return $user !== null; // Tout utilisateur authentifié peut écouter
});
