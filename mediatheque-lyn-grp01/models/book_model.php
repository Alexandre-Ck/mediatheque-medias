<?php
// Modèle pour les livres

/**
 * Récupère un livre par son id
 */
function get_book_by_id($id) {
    $query = "SELECT b.*, m.title, m.type, m.genre, m.description, m.stock_total, m.stock_available
              FROM book b
              INNER JOIN media m ON b.id = m.id
              WHERE b.id = ?
              LIMIT 1";
   
    return db_select_one($query, [$id]);
}

/**
 * Récupère le livre associé à un média
 */
function get_book_by_media($media_id) {
    $query = "SELECT * FROM book WHERE id = :media_id";
    return db_select_one($query, [':media_id' => $media_id]);
}

/**
 * Crée un nouveau livre 
 */
function create_book($id, $author, $isbn, $page_count, $publication_year) {
    $query = "INSERT INTO book (id, author, isbn, page_count, publication_year) 
              VALUES (:id, :author, :isbn, :page_count, :publication_year)";
    
    return db_execute($query, [
        ':id' => $id,
        ':author' => $author,
        ':isbn' => $isbn,
        ':page_count' => $page_count,
        ':publication_year' => $publication_year
    ]);
}

/**
 * Met à jour un livre
 */
function update_book($id, $author, $isbn, $page_count, $publication_year) {
    $query = "UPDATE book 
              SET author = :author, isbn = :isbn, page_count = :page_count, publication_year = :publication_year
              WHERE id = :id";
    
    return db_execute($query, [
        ':author' => $author,
        ':isbn' => $isbn,
        ':page_count' => $page_count,
        ':publication_year' => $publication_year,
        ':id' => $id
    ]);
}

/**
 * Supprime un livre
 */
function delete_book($id) {
    $query = "DELETE FROM book WHERE id = ?";
    return db_execute($query, [$id]);
}

/**
 * Récupère tous les livres avec leurs infos média
 */
function get_all_books($limit = null, $offset = 0) {
    $query = "SELECT b.*, m.title, m.genre, m.description, m.stock_total, m.stock_available
              FROM book b
              INNER JOIN media m ON b.id = m.id
              ORDER BY m.created_at DESC";
    
    if ($limit !== null) {
        $query .= " LIMIT $offset, $limit";
    }
    
    return db_select($query);
}

/**
 * Compte le nombre total de livres
 */
function count_books() {
    $query = "SELECT COUNT(*) AS total FROM book";
    $row = db_select_one($query);
    return $row['total'] ?? 0;
}
