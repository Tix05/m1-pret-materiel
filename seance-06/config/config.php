<?php
if (!defined('DB_FILE')) {
    define('DB_FILE', getenv('DB_FILE') ?: __DIR__ . '/../data/pret.sqlite');
}
const RACINE = __DIR__ . '/..';
const NOM_APPLICATION = 'Prêt de matériel';
