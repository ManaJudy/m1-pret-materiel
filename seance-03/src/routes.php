<?php
// Méthode, chemin, action à appeler. {id} capture un nombre entier,
// transmis au paramètre du même nom dans l'action ($id).
return [
    ['GET',  '/',                    'action_accueil'],
    ['GET',  '/equipements',         'action_liste'],
    ['GET',  '/equipements/{id}',    'action_detail'],
    ['GET',  '/prets/nouveau',       'action_formulaire'],
    ['POST', '/prets/nouveau',       'action_enregistrer'],
    ['POST', '/prets/{id}/retour',   'action_retour'],
];
