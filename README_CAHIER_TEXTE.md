# Application Web de Gestion du Cahier de Texte pour les Professeurs

## Description

Cette application web permet aux professeurs de remplir leur cahier de texte après chaque session (cours ou TP) et permet à l'administrateur de gérer les professeurs, groupes, filières, modules et matières.

## Technologies utilisées

- **Backend:** Laravel (PHP)
- **Frontend:** Blade Templates avec Bootstrap 5
- **Base de données:** MySQL
- **Authentification:** Laravel Auth avec guard personnalisé pour les professeurs

## Structure du projet

### Modèles

- `Professeur`: Gère les professeurs avec authentification
- `Filiere`: Gère les filières académiques
- `Groupe`: Gère les groupes d'étudiants (appartient à une filière)
- `Matiere`: Gère les matières
- `Module`: Gère les modules (appartient à une matière)
- `CahierTexte`: Gère les cahiers de texte remplis par les professeurs

### Relations

- Un groupe appartient à une filière
- Un module appartient à une matière
- Un professeur peut être assigné à plusieurs modules (relation many-to-many)
- Un professeur peut être assigné à plusieurs groupes (relation many-to-many)
- Un cahier de texte appartient à un professeur, un module et un groupe

## Installation

1. **Cloner le projet** (si nécessaire)

2. **Installer les dépendances:**
```bash
composer install
```

3. **Configurer la base de données:**
   - Créer une base de données MySQL
   - Configurer le fichier `.env` avec vos paramètres de base de données:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=votre_base_de_donnees
   DB_USERNAME=votre_utilisateur
   DB_PASSWORD=votre_mot_de_passe
   ```

4. **Exécuter les migrations:**
```bash
php artisan migrate
```

5. **Démarrer le serveur:**
```bash
php artisan serve
```

## Utilisation

### Partie Administrateur

L'administrateur peut accéder à toutes les fonctionnalités de gestion via les routes `/admin/*`:

- **Gestion des professeurs:** `/admin/professeurs`
  - Créer, modifier, supprimer des professeurs
  - Les professeurs peuvent se connecter avec leur email et mot de passe

- **Gestion des filières:** `/admin/filieres`
  - Créer, modifier, supprimer des filières

- **Gestion des groupes:** `/admin/groupes`
  - Créer, modifier, supprimer des groupes
  - Chaque groupe doit être associé à une filière

- **Gestion des matières:** `/admin/matieres`
  - Créer, modifier, supprimer des matières

- **Gestion des modules:** `/admin/modules`
  - Créer, modifier, supprimer des modules
  - Chaque module doit être associé à une matière

- **Assignations:** `/admin/assignations`
  - Assigner des modules et des groupes aux professeurs
  - Un professeur ne peut remplir un cahier de texte que pour les modules et groupes qui lui sont assignés

- **Consultation des cahiers:** `/admin/cahiers`
  - Consulter tous les cahiers de texte remplis par les professeurs

### Partie Professeur

1. **Connexion:** `/login`
   - Les professeurs se connectent avec leur email et mot de passe

2. **Tableau de bord:** `/professeur/dashboard`
   - Voir l'historique de leurs cahiers de texte
   - Accéder aux fonctionnalités de création/modification

3. **Créer un cahier de texte:** `/professeur/cahier/create`
   - Sélectionner le module et le groupe (uniquement ceux qui lui sont assignés)
   - Remplir la date, le type de session (cours ou TP), le contenu et les remarques

4. **Modifier/Supprimer:** Depuis le tableau de bord, chaque cahier peut être modifié ou supprimé

## Routes principales

### Authentification
- `GET /login` - Page de connexion
- `POST /login` - Traitement de la connexion
- `POST /logout` - Déconnexion

### Admin
- `/admin/professeurs/*` - Gestion des professeurs
- `/admin/filieres/*` - Gestion des filières
- `/admin/groupes/*` - Gestion des groupes
- `/admin/matieres/*` - Gestion des matières
- `/admin/modules/*` - Gestion des modules
- `/admin/assignations/*` - Gestion des assignations
- `/admin/cahiers/*` - Consultation des cahiers

### Professeur
- `/professeur/dashboard` - Tableau de bord
- `/professeur/cahier/*` - Gestion des cahiers de texte

## Notes importantes

- Les migrations sont prêtes mais la base de données doit être créée manuellement
- L'authentification utilise un guard personnalisé `professeur` configuré dans `config/auth.php`
- Les professeurs ne peuvent remplir des cahiers que pour les modules et groupes qui leur sont assignés
- L'administrateur peut consulter tous les cahiers de texte

## Structure des fichiers créés

### Modèles
- `app/Models/Professeur.php`
- `app/Models/Filiere.php`
- `app/Models/Groupe.php`
- `app/Models/Matiere.php`
- `app/Models/Module.php`
- `app/Models/CahierTexte.php`

### Contrôleurs
- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/AdminController.php`
- `app/Http/Controllers/ProfesseurController.php`

### Migrations
- `database/migrations/2025_12_20_100000_create_filieres_table.php`
- `database/migrations/2025_12_20_100001_create_matieres_table.php`
- `database/migrations/2025_12_20_100002_create_professeurs_table.php`
- `database/migrations/2025_12_20_100003_create_groupes_table.php`
- `database/migrations/2025_12_20_100004_create_modules_table.php`
- `database/migrations/2025_12_20_100005_create_professeur_module_table.php`
- `database/migrations/2025_12_20_100006_create_professeur_groupe_table.php`
- `database/migrations/2025_12_20_100007_create_cahier_textes_table.php`

### Vues
- `resources/views/auth/login.blade.php`
- `resources/views/layouts/admin.blade.php`
- `resources/views/layouts/professeur.blade.php`
- `resources/views/admin/*` - Toutes les vues admin
- `resources/views/professeur/*` - Toutes les vues professeur

