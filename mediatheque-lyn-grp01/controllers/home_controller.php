<?php
// Contrôleur pour la page d'accueil


/**
 * Page à propos
 */
function home_about() {
    $data = [
        'title' => 'À propos',
        'content' => 'Cette application est un starter kit PHP MVC développé avec une approche procédurale.'
    ];
    
    load_view_with_layout('home/about', $data);
}

/**
 * Page contact
 */
function home_contact() {
    $data = [
        'title' => 'Contact'
    ];
    
    if (is_post()) {
        $name = clean_input(post('name'));
        $email = clean_input(post('email'));
        $message = clean_input(post('message'));
        
        // Validation simple
        if (empty($name) || empty($email) || empty($message)) {
            set_flash('error', 'Tous les champs sont obligatoires.');
        } elseif (!validate_email($email)) {
            set_flash('error', 'Adresse email invalide.');
        } else {
            // Ici vous pourriez envoyer l'email ou sauvegarder en base
            set_flash('success', 'Votre message a été envoyé avec succès !');
            redirect('home/contact');
        }
    }
    
    load_view_with_layout('home/contact', $data);
} 


/**
 * Page profile
 */
function home_profile() {
    $data = [
        'title' => 'Profile',
        'message' => 'Bienvenue sur votre profil',
        'content' => 'Cette application est un starter kit PHP MVC développé avec une approche procédurale.'
    ];
    
    load_view_with_layout('home/profile', $data);
} 

/**
 * Page test
 */
function home_test() {
    $data = [
        'title' => 'Page test',
        'message' => 'Bienvenue sur votre page test',
    ];
    
    load_view_with_layout('home/test', $data);
} 


// Function pour les FILTRES et rechcherche 
function home_index() {
    $search = isset($_GET['search']) ? ($_GET['search']) : '';
// récupérer les filtres

// isset vérifie si l’utilisateur a choisi un type dans le formulaire
// ? veut dire opération ternaire 
// si isset($_GET['type']) est vrai prend la valeur de $_GET['type'] donc book, movie ou game
// sinon met une chaîne vide ''
    $type  = isset($_GET['type']) ? ($_GET['type']) : '';
    $genre = isset($_GET['genre']) ? ($_GET['genre']) : '';
    $dispo = isset($_GET['dispo']) ? ($_GET['dispo']) : '';

// si une y a une recherche ou au moins un filtre choisi
    if (!empty($search) || !empty($type) || !empty($genre) || !empty($dispo)) {
// lance la recherche avec filtres
        $medias = search_medias_with_filters($search, $type, $genre, $dispo);
    } else {
// sinon récupère tous les médias
        $medias = get_all_medias();
    }
// prépare les données à envoyer à la vue 
    $data = [
        'title' => 'Accueil',
        'medias' => $medias, 
        'search' => $search,
        'type'   => $type,
        'genre'  => $genre,
        'dispo'  => $dispo
    ];
// charge la vue home/index avec ces données
    load_view_with_layout('home/index', $data);
}
// FIN FILTRES