# ASXEL — Portfolio

Portfolio de **Dopollo Asxel**, développeur Full-Stack Web & Mobile basé à Cotonou (Bénin).

Design sombre et futuriste, animations fluides et entièrement responsive (ordinateur, tablette, téléphone).

## Stack

- **PHP** : pages et configuration centralisée (`config.php`)
- **JavaScript** : interactions, [Motion](https://motion.dev) pour les animations, [Lucide](https://lucide.dev) pour les icônes
- Effets inspirés de **Magic UI**, **Aceternity UI** et **React Bits** (bordure lumineuse, spotlight, cartes 3D, texte qui se décode, grille de points, boutons aimantés…)

## Projets présentés

| Projet | Type |
|---|---|
| Consilium — Étude notariale | Site vitrine |
| Planning & Rendez-vous notarial | Application de gestion |
| Groupe Janice Internationale | Plateforme immobilière |
| NUMA — Gestion de boutique | Application de gestion |

## Lancer en local

1. Placer le dossier dans `xampp/htdocs/`
2. Démarrer Apache dans XAMPP
3. Ouvrir `http://localhost/PORFOLIO-ASXEL/`

## Modifier le contenu

Tout se modifie dans **`config.php`** : infos personnelles, contacts, compétences, projets, projets en cours.

## Version en ligne (GitHub Pages)

GitHub Pages n'exécute pas le PHP : le dossier **`docs/`** contient une version HTML statique générée automatiquement.

Après chaque modification :

```bash
php build.php
git add -A
git commit -m "Mise à jour du portfolio"
git push
```

## Contact

- WhatsApp : 01 57 59 72 6
- Email : asxeldopollo926@gmail.com
