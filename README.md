# Système de Réservation de Vols

Un système complet de réservation de vols développé avec Laravel, permettant aux utilisateurs de rechercher des vols, effectuer des réservations, sélectionner des sièges et effectuer des paiements en ligne.

## 🚀 Fonctionnalités

### Pour les Utilisateurs
- **Recherche de Vols** : Recherche intuitive de vols par destination, date et nombre de passagers
- **Réservation de Vols** : Processus de réservation simplifié avec validation des données
- **Sélection de Sièges** : Interface interactive pour choisir son siège avec mise à jour en temps réel
- **Paiement Sécurisé** : Intégration Stripe pour des paiements sécurisés
- **Génération de Billets** : Billets PDF avec codes QR envoyés par email
- **Gestion des Réservations** : Consultation, modification et annulation des réservations
- **Tableau de Bord** : Vue d'ensemble des réservations et historique

### Fonctionnalités Techniques
- **Authentification** : Système d'authentification complet avec Laravel Breeze
- **Temps Réel** : Mise à jour en temps réel de la disponibilité des sièges avec Pusher
- **API Externe** : Intégration avec une API de vols pour synchronisation des données
- **Emails Automatisés** : Envoi automatique de confirmations et billets
- **Génération PDF** : Billets au format PDF avec codes QR
- **File d'Attente** : Traitement asynchrone des tâches lourdes

## 🛠️ Technologies Utilisées

- **Framework** : Laravel 12
- **Frontend** : Blade Templates, Tailwind CSS, JavaScript
- **Base de Données** : MySQL / SQLite
- **Paiements** : Stripe
- **Temps Réel** : Pusher
- **PDF** : DomPDF
- **Codes QR** : SimpleSoftwareIO QR Code
- **Authentification** : Laravel Breeze
- **File d'Attente** : Laravel Queues

## 📋 Prérequis

- PHP 8.2 ou supérieur
- Composer
- Node.js et npm
- MySQL ou SQLite
- Clé API Stripe
- Compte Pusher (optionnel pour le temps réel)

## 🚀 Installation

### 1. Clonage du Repository
```bash
git clone <url-du-repository>
cd flight-booking
```

### 2. Installation des Dépendances
```bash
composer install
npm install
```

### 3. Configuration de l'Environnement
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configuration de la Base de Données
Modifiez le fichier `.env` avec vos paramètres de base de données :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flight_booking
DB_USERNAME=votre_username
DB_PASSWORD=votre_password
```

### 5. Configuration Stripe
Ajoutez vos clés Stripe dans le fichier `.env` :
```env
STRIPE_KEY=votre_clé_publique_stripe
STRIPE_SECRET=votre_clé_secrète_stripe
```

### 6. Configuration Pusher (optionnel)
Pour les mises à jour en temps réel :
```env
PUSHER_APP_ID=votre_app_id
PUSHER_APP_KEY=votre_app_key
PUSHER_APP_SECRET=votre_app_secret
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1
```

### 7. Migration et Seed
```bash
php artisan migrate
php artisan db:seed
```

### 8. Construction des Assets
```bash
npm run build
```

### 9. Démarrage du Serveur
```bash
php artisan serve
```

Pour le développement avec rechargement automatique :
```bash
composer run dev
```

## 📖 Utilisation

### Inscription et Connexion
1. Accédez à l'application
2. Créez un compte ou connectez-vous
3. Vous serez redirigé vers le tableau de bord

### Recherche de Vols
1. Depuis le tableau de bord, cliquez sur "Rechercher des Vols"
2. Remplissez les critères de recherche (départ, arrivée, date, passagers)
3. Consultez les résultats et sélectionnez un vol

### Réservation
1. Après avoir sélectionné un vol, cliquez sur "Réserver"
2. Remplissez les informations des passagers
3. Sélectionnez vos sièges
4. Procédez au paiement

### Gestion des Réservations
- **Consulter** : Depuis le tableau de bord, cliquez sur une réservation
- **Modifier** : Utilisez le bouton "Modifier" sur la page de réservation
- **Annuler** : Utilisez le bouton "Annuler" (selon les conditions)

## 🏗️ Architecture

### Modèles
- **User** : Utilisateurs du système
- **Flight** : Informations des vols
- **Reservation** : Réservations des utilisateurs
- **Seat** : Sièges disponibles par vol
- **Payment** : Transactions de paiement
- **Ticket** : Billets générés

### Contrôleurs
- **DashboardController** : Gestion du tableau de bord
- **FlightController** : Recherche et affichage des vols
- **ReservationController** : Gestion des réservations
- **SeatController** : Sélection et gestion des sièges
- **PaymentController** : Traitement des paiements

### Services
- **FlightApiService** : Intégration avec l'API de vols
- **PaymentService** : Gestion des paiements Stripe
- **TicketService** : Génération des billets et PDF

### Vues
- **dashboard** : Tableau de bord utilisateur
- **flights/** : Pages liées aux vols
- **reservations/** : Gestion des réservations
- **payments/** : Processus de paiement
- **emails/** : Templates d'emails

## 🔧 Commandes Artisan Utiles

```bash
# Synchronisation des vols depuis l'API
php artisan flights:sync

# Nettoyage des réservations expirées
php artisan reservations:cleanup

# Génération de tickets de test
php artisan tickets:generate
```

## 🧪 Tests

```bash
# Exécution des tests
php artisan test

# Tests avec couverture
php artisan test --coverage
```

## 📁 Structure du Projet

```
flight-booking/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   ├── Services/
│   ├── Mail/
│   └── Policies/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
├── routes/
│   └── web.php
├── public/
├── storage/
├── tests/
├── composer.json
├── package.json
└── README.md
```

## 🤝 Contribution

1. Fork le projet
2. Créez votre branche de fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. Committez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Pushez vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📝 Licence

Ce projet est sous licence MIT - voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 📞 Support

Pour toute question ou problème :
- Ouvrez une issue sur GitHub
- Contactez l'équipe de développement

## 🔄 Mises à Jour

### Version 1.0.0
- Fonctionnalités de base de réservation
- Intégration Stripe
- Génération de billets PDF
- Interface utilisateur responsive

### À Venir
- Application mobile
- Notifications push
- Programme de fidélité
- Intégration avec plus de compagnies aériennes
