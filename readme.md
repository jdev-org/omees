# OMEES — Outils numériques

Ce dépôt est dédié au développement et à la maintenance des outils numériques de l’OMEES.

Il centralise le code source du thème WordPress du site internet ainsi que les configurations et ressources des applications cartographiques mviewer.

## Structure du dépôt

| Dossier | Description |
|---|---|
| `website/` | Thème WordPress personnalisé |
| `mviewer-apps/` | Applications cartographiques mviewer |

## Site internet

Le site internet de l’OMEES repose sur le CMS WordPress et utilise un thème personnalisé développé avec le framework Bootstrap 5.

- **Code source :** `website/`
- **Technologies :** WordPress, PHP, Bootstrap 5, SCSS et JavaScript
- **Site internet :** https://omees.fr/

Le thème est à déployer dans le répertoire `wp-content/themes/` de l’installation WordPress.

## Applications cartographiques

Les applications cartographiques de l’OMEES reposent sur la solution open source mviewer.

Le dossier `mviewer-apps/` contient les fichiers de configuration XML ainsi que les ressources associées aux différentes applications.

- **Code source :** `mviewer-apps/`
- **Répertoire de déploiement :** `cartes/apps/`
- **Accès aux applications :** https://omees.fr/cartes/?config=apps/monapp.xml

Les fichiers de configuration et les ressources associées doivent être déployés dans le répertoire de destination en conservant leur arborescence.
