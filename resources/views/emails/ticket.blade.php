<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Votre billet de vol</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #0d6efd;">Votre billet de vol</h1>

        <p>Bonjour {{ $reservation->getFullPassengerName() }},</p>

        <p>Votre réservation a été confirmée avec succès. Votre billet est attaché à cet email.</p>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h3 style="margin-top: 0;">Détails de la réservation</h3>
            <p><strong>Référence :</strong> {{ $reservation->booking_reference }}</p>
            <p><strong>Vol :</strong> {{ $reservation->flight->flight_number }}</p>
            <p><strong>Trajet :</strong> {{ $reservation->flight->departure_city }} → {{ $reservation->flight->arrival_city }}</p>
            <p><strong>Départ :</strong> {{ $reservation->flight->departure_time->format('d/m/Y H:i') }}</p>
            <p><strong>Siège(s) :</strong> {{ $reservation->seats->pluck('seat_number')->join(', ') }}</p>
        </div>

        <p>Merci d'avoir choisi notre service de réservation de vols.</p>

        <p>Cordialement,<br>
        L'équipe RésaVols Pro</p>
    </div>
</body>
</html>
