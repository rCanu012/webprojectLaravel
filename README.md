# TicketOwl — README 

## Aperçu
TicketOwl est une appli interne de suivi de projets, tickets et clients. Les ajouts principaux portent sur la gestion des clients (CRUD + création via modal), ainsi que l’édition/création de projets et de tickets.

## Fonctionnalités ajoutées/modifiées
- Gestion des clients (liste, détail, édition, suppression) avec contrôle d’accès admin côté contrôleur.
- Création rapide d’un client depuis la page de liste via une modal + appel API JSON.
- Formulaires enrichis pour la création/édition de projets (client, contrat, heures, coworkers).
- Formulaire de création de ticket avec sélection du projet.
- Page de login personnalisée (branding TicketOwl).

## Flux “Nouveau client” (modal + API)
1. Sur la page `Clients Directory`, bouton “New Client” ouvre une modal.
2. Le formulaire envoie un `POST` JSON vers l’API protégée par Sanctum.
3. En cas de succès, le client est injecté directement dans le tableau sans rechargement de page.

Fichiers concernés :
- `resources/views/clients/list.blade.php`
- `public/assets/js/clients-modal.js`
- `routes/api.php`
- `app/Http/Controllers/ClientController.php`

## Routes web (ajouts/usage)
Clients :
- `GET /clients/list` → liste
- `GET /clients/{id}/show` → détail
- `GET /clients/{id}/edit` → édition
- `PUT /clients/{id}/update` → update
- `DELETE /clients` → suppression

Projects & Tickets:
- `GET /.../list` → liste
- `GET /.../{id}/show` → détail
- `GET /.../{id}/edit` → édition
- `PUT /.../{id}/update` → update
- `GET /.../create` → création
- `GET /.../store` → création

Tickets :
- `PUT /tickets/{id}/time_update` → Mise à jour du temps passé sur le ticket
- `PUT /tickets/{id}/status` -> Mis à jour du status du ticket

Fichier : `routes/web.php`

## Route API
Clients :
- `POST /api/clients` → création via JSON

Fichier : `routes/api.php`

## Détails par fichiers clés
- `app/Http/Controllers/ClientController.php`
  - `index`, `show`, `edit`, `update`, `destroy` pour le CRUD clients.
  - `storeApi` pour la création JSON utilisée par la modal.
  - Vérification du rôle admin avant actions sensibles.
- `resources/views/clients/list.blade.php`
  - Tableau des clients + modal de création.
  - Formulaire de suppression par client.
- `resources/views/clients/edit.blade.php`
  - Formulaire d’édition + bouton de suppression.
- `resources/views/clients/show.blade.php`
  - Détail client + suppression.
- `public/assets/js/clients-modal.js`
  - Ouverture/fermeture de la modal.
  - Validation simple (champs requis).
  - Envoi `fetch` JSON et injection dans le tableau.
- `resources/views/projects/create.blade.php`
  - Sélecteur client, contrat, heures budgétées, coworkers (multi-select).
- `resources/views/projects/edit.blade.php`
  - Idem création + pré-remplissage + suppression.
- `resources/views/tickets/create.blade.php`
  - Sélecteur de projet (affiche aussi le client).
- `resources/views/auth/login.blade.php`
  - Page login custom (logo + branding TicketOwl).

## Scripts front liés aux ajouts
- `public/assets/js/clients-modal.js` (remplace l’ancienne logique `clients-list.js` supprimée)

