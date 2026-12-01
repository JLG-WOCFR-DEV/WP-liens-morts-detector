<!-- readme-explicatif-fr -->

# Liens Morts Detector · Suivre les liens cassés jusqu’à leur source

Détecter les liens et images en échec, examiner les résultats et préparer les corrections dans WordPress.

*Version documentée sur la branche `main`, révision `1cbe32b8`.*

![Panneau de l’éditeur de blocs dans le dépôt](docs/readme/01-apercu.webp)

*Panneau de l’éditeur de blocs dans le dépôt* [Source](https://github.com/JLG-WOCFR-DEV/WP-liens-morts-detector/blob/1cbe32b8723670505776fda0ae1f55979ffae6dc/docs/images/block-editor-panel.b64)

## L’idée centrale

La collecte repère les URL dans des sources différentes, la file les regroupe par lots et la vérification distingue le résultat HTTP du contexte éditorial où l’URL a été trouvée.

## Suivre le code

- [`liens-morts-detector-jlg/liens-morts-detector-jlg.php`](https://github.com/JLG-WOCFR-DEV/WP-liens-morts-detector/blob/1cbe32b8723670505776fda0ae1f55979ffae6dc/liens-morts-detector-jlg/liens-morts-detector-jlg.php)
- [`liens-morts-detector-jlg/includes/Scanner/ScanQueue.php`](https://github.com/JLG-WOCFR-DEV/WP-liens-morts-detector/blob/1cbe32b8723670505776fda0ae1f55979ffae6dc/liens-morts-detector-jlg/includes/Scanner/ScanQueue.php)
- [`liens-morts-detector-jlg/includes/blc-cron.php`](https://github.com/JLG-WOCFR-DEV/WP-liens-morts-detector/blob/1cbe32b8723670505776fda0ae1f55979ffae6dc/liens-morts-detector-jlg/includes/blc-cron.php)
- [`liens-morts-detector-jlg/includes/blc-reporting.php`](https://github.com/JLG-WOCFR-DEV/WP-liens-morts-detector/blob/1cbe32b8723670505776fda0ae1f55979ffae6dc/liens-morts-detector-jlg/includes/blc-reporting.php)

## Stack technique

PHP, WordPress, WP-Cron, WP-CLI, interface JavaScript et outils Playwright/Jest.

## Essayer

Sur un site de test, ajouter un lien volontairement cassé et une redirection, lancer l’analyse et comparer leurs résultats dans l’administration.

Installer ou copier le dossier du plugin sur un site WordPress de test, puis activer l’extension dans l’administration.

## Pour aller plus loin

- [Guide d’origine](README-GUIDE.md)
- [Tutoriel Nodevember de yapitw, modèle éditorial](https://github.com/yapitw/nodevember/blob/main/2026/day02-furniture-v3-corner/tutorial/README.md)
