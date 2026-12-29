<?php
const RACINE = __DIR__ . '/..';
const NOM_APPLICATION = 'Prêt de matériel';

// Les tests définissent DB_FILE avant d'inclure ce fichier, pour utiliser une autre base
defined('DB_FILE') || define('DB_FILE', RACINE . '/data/pret.sqlite');
