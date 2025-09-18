<?php
/**
 * Point d'entrée principal de l'application PHP MVC
 * 
 * Ce fichier initialise l'application et lance le système de routing
 */

// Démarrer la session
session_start();

// Charger la configuration
require_once '../config/database.php';

// Charger les fichiers core
require_once CORE_PATH . '/database.php';
require_once CORE_PATH . '/router.php';
require_once CORE_PATH . '/view.php';

// Charger les fichiers utilitaires
require_once INCLUDE_PATH . '/helpers.php';

// Charger les modèles
require_once MODEL_PATH . '/user_model.php';
require_once MODEL_PATH . '/media_model.php';



// CONFIGURATION DES ERREURS
// afficher toutes les erreurs
error_reporting(E_ALL);
// ne pas afficher à l'écran du site
ini_set('display_errors', 0);
// activer la journalisation
ini_set('log_errors', 1);
// chemin pour relier le fichier php-error.log
ini_set('error_log', __DIR__ . '/../core/logs/php-error.log');
// / timezone
date_default_timezone_set('Europe/Paris');

// Test d'erreur volontaire pour vérifier le log
// provoque un NOTICE
//  echo $variable_inexistante; 
//  trigger_error("Erreur volontaire pour test du log", E_USER_WARNING); 

// Lancer le système de routing
dispatch(); 
