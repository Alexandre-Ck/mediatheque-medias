<?php
// Modèle pour les films

/**
 * Récupère un film par son id
 */
function get_movie_by_id($id) {
    $query = "SELECT mo.*, m.title, m.type, m.genre, m.description, m.stock_total, m.stock_available
              FROM movie mo
              INNER JOIN media m ON mo.id = m.id
              WHERE mo.id = ?
              LIMIT 1";
   
    return db_select_one($query, [$id]);
}

/**
 * Récupère le film associé à un média
 */
function get_movie_by_media($media_id) {
    $query = "SELECT * FROM movie WHERE id = :media_id";
    return db_select_one($query, [':media_id' => $media_id]);
}


/**
 * Crée un nouveau film 
 */
function create_movie($id, $director, $duration_min, $release_year, $classification) {
    $query = "INSERT INTO movie (id, director, duration_min, release_year, classification) 
              VALUES (:id, :director, :duration_min, :release_year, :classification)";
    
    return db_execute($query, [
        ':id' => $id,
        ':director' => $director,
        ':duration_min' => $duration_min,
        ':release_year' => $release_year,
        ':classification' => $classification
    ]);
}

/**
 * Met à jour un film
 */
function update_movie($id, $director, $duration_min, $release_year, $classification) {
    $query = "UPDATE movie 
              SET director = :director, duration_min = :duration_min, release_year = :release_year, classification = :classification
              WHERE id = :id";
    
    return db_execute($query, [
        ':director' => $director,
        ':duration_min' => $duration_min,
        ':release_year' => $release_year,
        ':classification' => $classification,
        ':id' => $id
    ]);
}

/**
 * Supprime un film
 */
function delete_movie($id) {
    $query = "DELETE FROM movie WHERE id = ?";
    return db_execute($query, [$id]);
}

/**
 * Récupère tous les films avec leurs infos média
 */
function get_all_movies($limit = null, $offset = 0) {
    $query = "SELECT mo.*, m.title, m.genre, m.description, m.stock_total, m.stock_available
              FROM movie mo
              INNER JOIN media m ON mo.id = m.id
              ORDER BY m.created_at DESC";
    
    if ($limit !== null) {
        $query .= " LIMIT $offset, $limit";
    }
    
    return db_select($query);
}


/**
 * Compte le nombre total de films
 */
function count_movies() {
    $query = "SELECT COUNT(*) AS total FROM movie";
    $row = db_select_one($query);
    return $row['total'] ?? 0;
}