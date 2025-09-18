<?php
// Contrôleur pour l’administration des médias

require_once __DIR__ . '/../models/media_model.php';
require_once __DIR__ . '/../models/movie_model.php';
require_once __DIR__ . '/../models/book_model.php';
require_once __DIR__ . '/../models/video_games_model.php';
require_once __DIR__ . '/../models/picture_model.php';
require_once __DIR__ . '/../models/user_model.php';
require_once __DIR__ . '/../models/loan_model.php';





/**
 * Affiche le nombre de media et utilsateur
 */
function admin_index() {
    require_admin();
   

    $total_movies = count_movies();
    $total_books  = count_books();
    $total_video_games = count_video_games();
    $total_users = count_users();
    $total_loans = count_loans();
    $total_loans_late = count_late_loans();

    $data = [
        'title' => 'Administration des médias',
        'total_movies' => $total_movies,
        'total_books'  => $total_books,
        'total_video_games' => $total_video_games,
        'total_users' => $total_users,
        'total_loans' => $total_loans,
        'total_loans_late' => $total_loans_late
    ];

    load_view_with_layout('admin/index', $data, 'layout_admin');
}

/**
 * Affiche la liste des médias
 */
function admin_medias() {
    require_admin();
    $medias = get_all_medias();

    $data = [
        'title' => 'Administration des médias',
        'medias' => $medias
        
    ];

    load_view_with_layout('admin/medias', $data, 'layout_admin');
}



/**
 * Création d’un média
 */
function admin_create() {
    require_admin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'] ?? '';
        $type = $_POST['type'] ?? '';
        $genre = $_POST['genre'] ?? '';
        $description = $_POST['description'] ?? '';
        $stock_total = (int) ($_POST['stock_total'] ?? 0);
        $stock_available = $stock_total;

        // Champs spécifiques
        $director = $_POST['director'] ?? null;
        $duration_min = $_POST['duration_min'] ?? null;
        $release_year = $_POST['release_year'] ?? null;
        $classification = $_POST['classification'] ?? null;

        $author = $_POST['author'] ?? null;
        $page_count = $_POST['page_count'] ?? null;
        $isbn = $_POST['isbn'] ?? null;
        $publication_year = $_POST['publication_year'] ?? null;

        $editor = $_POST['editor'] ?? null;
        $platform = $_POST['platform'] ?? null;
        $age_requirement = $_POST['age_requirement'] ?? null;
        

        if (!empty($title) && !empty($type)) {
            //Créer l'entrée media
            $media_id = create_media($title, $type, $genre, $description, $stock_total, $stock_available);

            if ($media_id) {
                //Upload image
                if (!empty($_FILES['file']['name'])) {
                    $image_path = upload_image($_FILES['file'], $type);

                    if ($image_path) {
                        $file_info = getimagesize(__DIR__ . '/../public/' . $image_path);
                        $mime_type = $file_info['mime'] ?? '';
                        $width = $file_info[0] ?? 0;
                        $height = $file_info[1] ?? 0;
                        $size = $_FILES['file']['size'] ?? 0;

                        add_picture($media_id, $image_path, $mime_type, $size, $width, $height);
                    }
                }

                //Spécifique selon le type
                 if ($type === 'movie') {
                    create_movie($media_id, $director, $duration_min, $release_year, $classification);
                } elseif ($type === 'book') {
                    create_book($media_id, $author, $isbn, $page_count, $publication_year);
                } elseif ($type === 'video_game') {
                    create_video_game($media_id, $editor, $platform, $age_requirement);
                }


                header("Location: " . url('admin/medias'));
                exit;
            } else {
                $error = "Erreur lors de l’enregistrement du média.";
            }
        } else {
            $error = "Veuillez remplir les champs obligatoires.";
        }
    }

    $data = [
        'title' => 'Ajouter un média',
        // 'error' => $error ?? null
    // D'ICI
    // j'ai ajouter en bas et mi en commit en haut
    // variable "error" qui sera envoyée à la vue
    // si $error existe déjà exemple erreur "champs obligatoires" garde sa valeur
    // sinon regarde si $_SESSION['error'] existe exemple erreur d’upload d’image
    // sinon c'est null
            'error' => $error ?? ($_SESSION['error'] ?? null)
        ];
    // j'ai ajouter ça 
    // supprime la variable de session pour pas qu’elle reste affichée
        unset($_SESSION['error']);
    // A ICI

    load_view_with_layout('admin/create', $data, 'layout_admin');
}




/**
 * Modification d’un média
 */
function admin_update($id) {
    require_admin();

    $media = get_media_by_id($id);

    if (!$media) {
        header('Location: ' . url('admin/medias'));
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'] ?? '';
        $type = $_POST['type'] ?? '';
        $genre = $_POST['genre'] ?? '';
        $description = $_POST['description'] ?? '';
        $stock_total = (int) ($_POST['stock_total'] ?? 0);
        $stock_available = (int) ($_POST['stock_available'] ?? $stock_total);

        // Champs spécifiques
        $director = $_POST['director'] ?? null;
        $duration_min = $_POST['duration_min'] ?? null;
        $release_year = $_POST['release_year'] ?? null;
        $classification = $_POST['classification'] ?? null;

        $author = $_POST['author'] ?? null;
        $page_count = $_POST['page_count'] ?? null;
        $isbn = $_POST['isbn'] ?? null;
        $publication_year = $_POST['publication_year'] ?? null;

        $editor = $_POST['editor'] ?? null;
        $platform = $_POST['platform'] ?? null;
        $age_requirement = $_POST['age_requirement'] ?? null;

        if (!empty($title) && !empty($type)) {
            // Mettre à jour l'entrée dans media
            update_media($id, $title, $type, $genre, $description, $stock_total, $stock_available);

            // Upload nouvelle image si envoyée
            if (!empty($_FILES['file']['name'])) {
                // Supprimer les anciennes images liées au média
                $old_pictures = get_pictures_by_media($id);
                foreach ($old_pictures as $pic) {
                    $file_path = __DIR__ . '/../public/' . $pic['path'];
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                    delete_picture($pic['id']);
                }

                // Upload la nouvelle image
                $image_path = upload_image($_FILES['file'], $type);

                if ($image_path) {
                    $file_info = getimagesize(__DIR__ . '/../public/' . $image_path);
                    $mime_type = $file_info['mime'] ?? '';
                    $width = $file_info[0] ?? 0;
                    $height = $file_info[1] ?? 0;
                    $size = $_FILES['file']['size'] ?? 0;

                    add_picture($id, $image_path, $mime_type, $size, $width, $height);
                }
            }

            // Mettre à jour les informations spécifiques selon le type
            if ($type === 'movie') {
                $movie = get_movie_by_media($id);
                if ($movie) {
                    update_movie($id, $director, $duration_min, $release_year, $classification);
                } else {
                    create_movie($id, $director, $duration_min, $release_year, $classification);
                }
            } elseif ($type === 'book') {
                $book = get_book_by_media($id);
                if ($book) {
                    update_book($id, $author, $isbn, $page_count, $publication_year);
                } else {
                    create_book($id, $author, $isbn, $page_count, $publication_year);
                }
            } elseif ($type === 'video_game') {
                $game = get_video_game_by_media($id);
                if ($game) {
                    update_video_game($id, $editor, $platform, $age_requirement);
                } else {
                    create_video_game($id, $editor, $platform, $age_requirement);
                }
            }

            header('Location: ' . url('admin/medias'));
            exit;
        } else {
            $error = "Veuillez remplir les champs obligatoires.";
        }
    }

    $data = [
        'title' => 'Modifier un média',
        'media' => $media,
        // 'error' => $error ?? null
  
    // j'ai ajouter en bas et mi en commit en haut
    // variable "error" qui sera envoyée à la vue
    // si $error existe déjà exemple erreur "champs obligatoires" garde sa valeur
    // sinon regarde si $_SESSION['error'] existe exemple erreur d’upload d’image
    // sinon c'est null
        'error' => $error ?? ($_SESSION['error'] ?? null)
    ];
    // j'ai ajouter ça 
    // supprime la variable de session pour pas qu’elle reste affichée
    unset($_SESSION['error']);


    load_view_with_layout('admin/update', $data, 'layout_admin');
}


/**
 * Suppression d’un média
 */
function admin_delete($id) {
    require_admin();

    // Récupérer le média
    $media = get_media_by_id($id);
    // Récupérer le user
    $user = get_user_by_id($id);
    if ($media) {
        // Supprimer toutes les images associées
        $pictures = get_pictures_by_media($id);
        foreach ($pictures as $pic) {
            $file_path = __DIR__ . '/../public/' . $pic['path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            delete_picture($pic['id']);
        }

        // Supprimer les entrées liées selon le type
        if ($media['type'] === 'movie') {
            delete_movie($id);
        } elseif ($media['type'] === 'book') {
            delete_book($id);
        } elseif ($media['type'] === 'video_game') {
            delete_video_game($id);
        }

        // Supprimer le média lui-même
        delete_media($id);
         // Redirection vers la liste
    header('Location: ' . url('admin/medias'));
    exit;
    }elseif ($user) {
       delete_user($id);
       
    // Redirection vers la liste
    header('Location: ' . url('admin/users'));
    exit;
    }

   
}




/**
 * Upload d'une image et retourne le chemin relatif
 */

function upload_image($file, $type) {
    require_admin();

    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
    // Cette ligne permet d'afficher le message d'erreur pour la taille 
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
                  set_flash('error', 'Photo trop lourde maximum 2 mo');
        }
        // aucun fichier envoyé
        return null; 
    }

    // taille maximum 2 Mo en octets
    $max_size = 2 * 1024 * 1024; 
    // si la taille du fichier dépasse la limite
    if ($file['size'] > $max_size) {
    // stocke un message d’erreur dans la session
          set_flash('error', 'Photo trop lourde maximum 2 mo');
    // arrête la fonction l’image n’est pas enregistrée
        return null;
    }

    // Extensions autorisées
    // formats autorisés
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    // récupère le nom du fichier
    $filename = basename($file['name']);
    // extraction des infos nom, extension
    $info = pathinfo($filename);
    // mise en minuscule de l’extension
    $extension = isset($info['extension']) ? strtolower($info['extension']) : '';
    // vérifie si lextension est dans la liste autorisée
    if (!in_array($extension, $allowed_extensions)) {
        
       set_flash('error', 'Format non autorisé, uniquement jpg, jpeg, png, gif.');
       
       return null;
    }

    // dossier selon type
    $folders = [
        'movie' => 'movies',
        'book' => 'books',
        'video_game' => 'video_games'
    ];
    $folder = $folders[$type] ?? 'others';

    // chemin du dossier cible
    $upload_dir = __DIR__ . "/../public/assets/images/{$folder}/";

    // créer le dossier si inexistant
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // infos du fichier
    $filename = basename($file['name']);
    $info = pathinfo($filename);
    $name = $info['filename'];
    $extension = isset($info['extension']) ? strtolower($info['extension']) : '';

    // fichier cible avec extension
    $target_path = $upload_dir . $name . '.' . $extension;

    // si un fichier du même nom existe déjà : ajouter un suffixe (_1, _2)
    $i = 1;
    while (file_exists($target_path)) {
        $target_path = $upload_dir . $name . "_{$i}." . $extension;
        $i++;
    }

    // déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        // retourner chemin relatif pour la BDD
        return "assets/images/{$folder}/" . basename($target_path);
    }

    return null;
}


/**
 * Affiche la liste des utilisateurs
 */
function admin_users() {
    require_admin();

    $users = get_all_users();

  
   

    $data = [
        'title' => 'Administration des utilisateurs',
        'users' => $users
        
        
    ];

    load_view_with_layout('admin/users', $data, 'layout_admin');
}

/**
 * Créer des utilisateurs
 */
function admin_create_user() {
    require_admin();

    if (is_post()) {
        $name = clean_input(post('name'));
        $email = clean_input(post('email'));
        $password = post('password');
        $confirm_password = post('confirm_password');
        $role = post('role') ?? 'user'; 

        // Validation...
        if (empty($name) || empty($email) || empty($password)) {
            set_flash('error', 'Tous les champs sont obligatoires.');
        } elseif (!validate_email($email)) {
            set_flash('error', 'Adresse email invalide.');
        } elseif (strlen($password) < 8) {
            set_flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
        } elseif ( strlen( $password ) == 0 ) {
            set_flash('error', 'Entrez un mot de passe ! !');
        } elseif ( ! preg_match("~^[\w]+$~", $password) ) {
            set_flash('error', 'Uniquement des lettres ou des chiffres !');
        } elseif ( ! preg_match("~[A-Z]~", $password) ) {
            set_flash('error', 'Au moins une Majuscule !');
        } elseif ( ! preg_match("~[0-9]~", $password) ) {
            set_flash('error', 'Au moins un chiffre !');
        } elseif( ! preg_match("~[!@#$%^&*()\-_=+{};:,<.>]~", $password) ) {
            set_flash('error', 'Au moins un caractère spécial !');
        } elseif ($password !== $confirm_password) {
            set_flash('error', 'Les mots de passe ne correspondent pas.');
        } elseif (get_user_by_email($email)) {
            set_flash('error', 'Cette adresse email est déjà utilisée.');
        } else {
            // Créer l'utilisateur avec rôle
            $user_id = create_user($name, $email, $password, $role);
            
            if ($user_id) {
                set_flash('success', "Utilisateur $role créé avec succès !");
                redirect('admin/users');
            } else {
                set_flash('error', "Erreur lors de la création de l'utilisateur.");
            }
        }
    }

    $data = [
        'title' => 'Ajouter un utilisateur'
    ];

    load_view_with_layout('admin/create_user', $data, 'layout_admin');
}




/**
 * Liste des emprunts
 */
function admin_loan() {
    require_admin();

    $loans = get_all_loans();

    $data = [
        'title' => 'Gestion des emprunts',
        'loans' => $loans
    ];

    load_view_with_layout('admin/loan', $data, 'layout_admin');
}


/**
 * Marquer un emprunt comme retourné
 */
function admin_return_loan($id) {
    require_admin();

    $loan = get_loan_by_id($id);

    if (!$loan) {
        set_flash('error', 'Emprunt introuvable.');
        redirect('admin/loan');
    }

    if ($loan['status'] !== 'en cours') {
        set_flash('warning', 'Cet emprunt est déjà terminé.');
        redirect('admin/loan');
    }

    if (update_loan_return($id, date('Y-m-d'))) {
        // Incrémenter stock du média
        update_media_stock($loan['id_m'], +1);

        set_flash('success', 'Emprunt marqué comme retourné.');
    } else {
        set_flash('error', 'Erreur lors de la mise à jour.');
    }

    redirect('admin/loan');
}





/**
 * Liste des stocks
 */
function admin_stocks() {
    require_admin();
    $medias = get_all_medias();

    $data = [
        'title' => 'Gestion des stocks',
        'medias' => $medias
    ];

    load_view_with_layout('admin/stocks', $data, 'layout_admin');
}



