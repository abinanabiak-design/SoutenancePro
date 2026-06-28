# SoutenancePro — Système de Gestion des Soutenances de Fin d'Études

SoutenancePro est une application web robuste développée avec le framework **Symfony**. Elle répond au besoin d'automatiser l'organisation des soutenances, la constitution des jurys, la répartition des salles physiques ainsi que le suivi des étudiants et des enseignants au sein d'un établissement universitaire.

---

## Fonctionnalités principales

- ** Authentification & Sécurité :** Gestion stricte des droits d'accès sectorisés selon deux profils clés : `Administrateur` et `Enseignant`.

- ** Gestion Académique (CRUD complet) :**
  - Enregistrement des étudiants et de leurs thèmes de mémoire (avec unicité stricte de l'e-mail).
  - Gestion du corps enseignant et de leurs spécialités.
  - Gestion du parc de salles (avec capacité d'accueil strictement supérieure à zéro).

- ** Planification intelligente (Anti-conflit) :** Programmation automatisée empêchant d'avoir deux soutenances simultanées dans la même salle, ou d'affecter un enseignant dans deux jurys différents sur le même créneau horaire.

- ** Tableaux de bord dynamiques :**
  - **Vue Admin :** Cartes d'indicateurs statistiques globaux (totaux des ressources).
  - **Vue Enseignant :** Calendrier de sessions personnalisé, volume d'engagements (présidences de jury) et détails des candidats affectés.

---

##  Instructions d'installation

### 1. Prérequis

Assurez-vous de disposer des éléments suivants sur votre machine de développement :

- **PHP 8.1** ou version supérieure
- **Composer** (gestionnaire de dépendances PHP)
- **MySQL** ou **MariaDB** (via XAMPP, WNMP ou une installation locale)
- **Symfony CLI** (fortement recommandé pour gérer le serveur local)

### 2. Clonage du projet

```bash
git clone https://github.com/ton-pseudo/SoutenancePro.git
cd SoutenancePro
```

### 3. Installation des dépendances

```bash
composer install
```

### 4. Configuration de l'environnement

Créez ou modifiez le fichier `.env.local` à la racine du projet et configurez la connexion à votre base de données locale :

```env
# Configuration pour MySQL / MariaDB (à adapter avec vos accès de connexion)
DATABASE_URL="mysql://root:@127.0.0.1:3306/soutenance_pro?serverVersion=8.0.30&charset=utf8mb4"
```

### 5. Initialisation de la base de données

```bash
# Création de la base de données locale
php bin/console doctrine:database:create

# Application des migrations pour créer l'ensemble des tables
php bin/console doctrine:migrations:migrate --no-interaction
```

### 6. Comptes de test par défaut

| Profil | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@soutenancepro.tg | `admin123` |
| Enseignant | shaban.abdoulatif@gmail.com | `Latif_soutenancepro@2026` |

---

##  Lancement de l'application

Démarrez le serveur de développement :

```bash
symfony server:start
```

> **Alternative sans Symfony CLI :**
> ```bash
> php -S localhost:8000 -t public/
> ```

Accédez ensuite à l'application via : [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

##  Commandes utiles

| Action | Commande |
|---|---|
| Vider le cache | `php bin/console cache:clear` |
| Lister les routes | `php bin/console debug:router` |
| Générer un mot de passe haché | `php bin/console security:hash-password` |
