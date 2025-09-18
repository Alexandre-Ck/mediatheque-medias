<?php
// Système de vues et templating

/**
 * Charge une vue avec des données
 */

/**Cette fonction sert à afficher une vue 
 * (= un fichier .php qui contient du HTML). */
function load_view($view, $data = []) {
    // Extraire les données en variables
    if (!empty($data)) {
// extract($data) : transforme ton tableau $data en variables.
/*Exemple si tu passes ['titre' => 'Accueil'], 
tu pourras utiliser $titre directement dans la vue. */
        extract($data);
    }

    // Chemin vers le fichier de vue
// $view_file : construit le chemin du fichier à charger.
    $view_file = VIEW_PATH . '/' . $view . '.php';

    // Vérifier si la vue existe
// file_exists() : vérifie si le fichier existe. 
// Si non erreur fatale.
    if (!file_exists($view_file)) {
        die("Vue non trouvée : $view");
    }

    // Charger la vue
// require $view_file : inclut le fichier PHP (et l’exécute).
    require $view_file;
}

/**
 * Charge une vue avec un layout
 */
function load_view_with_layout($view, $data = [], $layout = 'layout')
{
    // Démarrer la capture de sortie
// ob_start() : commence à capter ce qui va être affiché.
    ob_start();
    
    // Charger la vue (par ex. une page d’accueil).
    load_view($view, $data);
    
    // Récupérer le contenu de la vue et le met dans $content.
    $content = ob_get_clean();
    
//  Ajoute ce contenu dans les données à passer au layout.
    $data['content'] = $content;
    
// Charger le layout (par ex. views/layouts/layout.php) 
// et on lui injecte $content.
    load_view('layouts/' . $layout, $data);
}

/**
 * Inclut un partial
 */
function include_partial($partial, $data = [])
{
    // Extraire les données en variables
// Si on a reçu des données (par exemple ['user' => 'Alice'])
// Transforme les en variables ($user = "Alice")
    if (!empty($data)) {
        extract($data);
    }

    // Chemin vers le fichier partial
    // Construit le chemin du fichier du partial
    $partial_file = VIEW_PATH . '/partials/' . $partial . '.php';

    // Vérifier si le partial existe
    // Si le fichier existe inclut le
    if (file_exists($partial_file)) {
        require $partial_file;
    }
}

/**
 * Affiche les messages flash
 */
function flash_messages() {
// Vérifie si des messages flash existent dans la session
    if (isset($_SESSION['flash_messages'])) {
// Définition du chemin du fichier log (ici pas encore utilisé)
        $log_file = __DIR__ . '/logs/app.log';
// Récupère la date et l'heure actuelles
        $date = date_default_timezone_set('Europe/Paris');
$date = date('Y-m-d H:i:s');
// Parcourt tous les messages enregistrés
        foreach ($_SESSION['flash_messages'] as $type => $messages) {
// Si c'est un tableau (plusieurs messages du même type)
            if (is_array($messages)) {
                foreach ($messages as $message) {
// Affiche chaque message avec une classe CSS selon le type
                    echo "<div class='alert alert-$type'>$message</div>";
                    error_log(message: "[$date] [$type] $message\n", message_type: 3, destination: $log_file);
                }
// Sinon, si c'est juste un message unique
            } else {
                echo "<div class='alert alert-$type'>$messages</div>";
          error_log(message: "[$date] [$type] $messages\n", message_type: 3, destination: $log_file);
                
            }
        }
// Après affichage  supprime les messages
// (ils ne doivent s'afficher qu'une seule fois)
        unset($_SESSION['flash_messages']);
    }
} 

/*Explication simple
Les messages flash sont des petits messages temporaires (exemple : "Inscription réussie", "Erreur de connexion").
Ils sont stockés en session ($_SESSION) → ce qui permet de les afficher après une redirection.
$type = le style du message (success, error, warning…), utilisé dans le CSS.
 */