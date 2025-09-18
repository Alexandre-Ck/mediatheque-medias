<?php
// Contrôleur pour les médias

require_once __DIR__ . '/../models/media_model.php';
require_once __DIR__ . '/../models/picture_model.php';
require_once __DIR__ . '/../models/movie_model.php';
require_once __DIR__ . '/../models/book_model.php';
require_once __DIR__ . '/../models/video_games_model.php';

/**
 * Affiche la liste des médias
 */
function media_index() {

    $medias = get_all_medias();

    $movies       = get_all_movies();
    $video_games  = get_all_video_games();
    $books        = get_all_books();

    $data = [
        'title'       => 'Liste des médias',
        'medias'      => $medias,
        'movies'      => $movies,
        'video_games' => $video_games,
        'books'       => $books
    ];

    load_view_with_layout('home/index', $data);
}






/**
 * Affiche un seul média 
 */
function media_detail($id) {

    $media = get_media_by_id($id);
    $movie = get_movie_by_id($id);
    $book =  get_book_by_id($id);
    $video_game = get_video_game_by_id($id);
    

    $data = [
        'title' => 'Détails du média',
        'media' => $media,
        'movie' => $movie,
        'book' => $book,
        'video_game' => $video_game
    ];

    load_view_with_layout('media/detail', $data);
}










