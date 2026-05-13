# TODO - eEtudiant-app

## Étape 1 — Déboguer “page blanche”
- [x] Constater: `EtudiantController` est vide.
- [x] Constater: vues `resources/views/etudiants/{index,create,edit}.blade.php` sont vides (outil renvoie chaîne vide).

## Étape 2 — Implémenter le CRUD Étudiants
- [x] Mettre à jour `app/Http/Controllers/EtudiantController.php` : index/create/store/show/edit/update/destroy.
- [x] Ajouter validation + chargement `Filiere`.

## Étape 3 — Gérer l’upload photo

- [x] Stocker photo dans `storage/app/public/etudiants`.
- [x] Sauvegarder le nom/chemin dans `photo`.
- [x] Supprimer l’ancienne photo lors d’une mise à jour / suppression.


## Étape 4 — Remplir les vues Étudiants
- [x] Créer `resources/views/etudiants/index.blade.php`.
- [x] Créer `resources/views/etudiants/create.blade.php` (multipart/form-data).
- [x] Créer `resources/views/etudiants/edit.blade.php` (afficher photo actuelle).


## Étape 5 — Tester CRUD complet
- [ ] Tester: CRUD filières (déjà OK) + étudiants (ajouter/modifier/supprimer).
- [ ] Vérifier relation `filiere ↔ etudiant`.

