<?php
function flash_messages()
{
/* Vérifie si la variable de session $_SESSION['flash_messages'] existe.
Les messages flash sont stockés dans la session php pour qu’ils 
persistent entre deux pages.*/
    if (isset($_SESSION['flash_messages'])) {
// $log_file = chemin du fichier où on va écrire les logs (/logs/app.log)
        $log_file = __DIR__ . '/../logs/app.log';
// $date = l’heure actuelle pour savoir quand le message a été enregistré.
        $date = date_default_timezone_set('Europe/Paris');
$date = date('Y-m-d H:i:s');
    
// Foreach parcourt chaque message.
// $type : le type du message (ex: success, error, warning)
// $messages : le texte du ou des messages.
        foreach ($_SESSION['flash_messages'] as $type => $messages) {
            
/* Si $messages est un tableau (plusieurs messages pour le même type):
Affiche les avec du HTML (<div class='alert alert-success'>...)
écrit aussi dans le fichier app.log : [2025-08-27] [success] Inscription réussie*/            
            if (is_array($messages)) {
                foreach ($messages as $message) {
                    echo "<div class='alert alert-$type'>$message</div>";
                   error_log("[$date] [$type] $message\n", 3, $log_file);
                   error_log("[$date] [$type] $message\n", 3, $log_file);
                }
// Sinon s’il n y a qu’un message affiche le directement.
            } else {
                echo "<div class='alert alert-$type'>$messages</div>";
               error_log(message: "[$date] [$type] $messages\n", message_type: 3, destination: $log_file);
            }
        }
/* Unset c'est pour supprimés les messages de la session.
C’est pour ça qu’on les appelle des messages flash ils apparaissent une fois seulement. */
        unset($_SESSION['flash_messages']);
    }
}
// Sert à créer un message flash.
/* Ajoute le message dans la session.
Ensuite, quand flash_messages() sera appelé sur la page 
suivante il affichera le message et l’écrira dans le fichier de logs. */
function set_flash($type, $message)
{
    $_SESSION['flash_messages'][$type][] = $message;
}

/* Résumé :
- set_flash() → ajoute un message dans la session.
- flash_messages() → affiche tous les messages (avec un peu de HTML pour le style) et les supprime.
- Les messages sont aussi écrits dans logs/app.log pour garder une trace côté serveur.
- C’est utile pour informer l’utilisateur et déboguer côté serveur. */