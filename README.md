# ANLCA – Gestion des courriers

Application web de gestion des courriers (arrivée / départ) : suivi des dossiers, statuts, rappels par email,
registre imprimable, étiquettes QR, annuaire des correspondants, archives PDF, interface FR / AR / Tamazight.

**Stack :** PHP 8, MySQL / MariaDB, HTML / CSS / JavaScript (XAMPP).

## Installation (XAMPP)

1. Copier le dossier dans `C:\xampp\htdocs\ANLCA`.
2. Démarrer Apache et MySQL, puis importer `database/gestion_courriers.sql` via phpMyAdmin
   (⚠️ ce fichier supprime et recrée la base `gestion_courriers`).
3. Adapter `BASE_URL` et `MAIL_FROM` dans `config.php`.
4. Ouvrir `http://localhost:8080/ANLCA`.

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Super Admin | admin@admin.ma | Admin@12345 |
| Chef de service | chef@anlca.ma | Admin@12345 |
| Agent | employe@anlca.ma | Employe@12345 |

⚠️ À changer immédiatement (page *Utilisateurs*) avant toute utilisation réelle.

## Rappels par email

Configurer `sendmail` / SMTP dans XAMPP, puis planifier :
`php cron_rappels.php` (Planificateur de tâches Windows), ou lancer depuis *Administration > Rappels*.

Voir aussi `MISE_A_JOUR_v3.txt`.
