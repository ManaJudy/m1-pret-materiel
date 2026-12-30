<?php
// Les dates des prêts sont celles de Madagascar, même si la machine ou le conteneur est en UTC
date_default_timezone_set('Indian/Antananarivo');

const RACINE = __DIR__ . '/..';
const NOM_APPLICATION = 'Prêt de matériel';

// Réglages propres à chaque environnement : une variable absente ou vide laisse la valeur par défaut
define('JOURNAL_ERREURS', getenv('JOURNAL_ERREURS') ?: RACINE . '/data/erreurs.log');

// Les tests définissent DB_FILE avant d'inclure ce fichier, pour utiliser une autre base
defined('DB_FILE') || define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
