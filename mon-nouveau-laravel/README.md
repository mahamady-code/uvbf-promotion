# 🎓 UVBF - Portail de Promotion (Licence Informatique)

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)

Ce projet est une plateforme vitrine moderne conçue pour promouvoir la **Licence en Sciences Informatiques & Applications** de l'Université Virtuelle du Burkina Faso (UVBF). Elle permet aux futurs étudiants de découvrir le programme, les enseignants, et de réaliser leur pré-inscription en ligne.

---

## ✨ Fonctionnalités Clés

### 🌍 Partie Publique
- **Accueil Dynamique** : Présentation premium avec intégration vidéo et visuels modernes.
- **Catalogue des Formations** : Liste détaillée des filières disponibles.
- **Équipe Pédagogique** : Présentation des enseignants.
- **Actualités** : Flux d'informations sur la vie universitaire.
- **Pré-inscription en ligne** : Formulaire complet pour soumettre sa candidature.

### 🔐 Administration (Dashboard)
- **Tableau de Bord** : Statistiques en temps réel sur les inscriptions et les contenus.
- **Gestion CRUD** : Contrôle total sur les formations, enseignants et actualités.
- **Suivi des Candidats** : Visualisation et gestion des dossiers de pré-inscription.
- **Export de Données** : Possibilité d'exporter les listes de candidats.

---

## 🛠️ Stack Technique
- **Framework** : Laravel 11
- **Styling** : Tailwind CSS
- **Frontend** : Blade & Alpine.js
- **Base de données** : MySQL
- **Assets** : Vite.js

---

## 🚀 Installation & Lancement

1. **Cloner le projet**
   ```bash
   git clone https://github.com/mahamady-code/uvbf-promotion.git
   cd uvbf-promotion
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   npm install
   ```

3. **Configuration**
   - Copier le fichier `.env.example` vers `.env`
   - Configurer votre base de données dans le fichier `.env`
   - Générer la clé de l'application : `php artisan key:generate`

4. **Base de données**
   ```bash
   php artisan migrate:fresh
   ```

5. **Lancement**
   ```bash
   php artisan serve
   # Dans un autre terminal
   npm run dev
   ```

---

## 👤 Administration Rapide
Pour tester l'espace membre immédiatement, utilisez la route :
`http://127.0.0.1:8000/setup-admin`
*Identifiant par défaut : admin@uvbf.bf / password*

---

## 📸 Aperçu
*(Ajoutez ici vos captures d'écran une fois le site lancé)*

---
© 2026 Université Virtuelle du Burkina Faso (UVBF)
