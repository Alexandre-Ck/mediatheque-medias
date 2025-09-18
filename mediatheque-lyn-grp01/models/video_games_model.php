<?php
// Modèle pour les jeux video

/**
 * Récupère un jeux par son id
 */
function get_video_game_by_id($id)
{
    $query = "SELECT vg.*, m.title, m.type, m.genre, m.description, m.stock_total, m.stock_available
              FROM video_game vg
              INNER JOIN media m ON vg.id = m.id
              WHERE vg.id = ?
              LIMIT 1";

    return db_select_one($query, [$id]);
}

/**
 * Récupère le jeux associé à un média
 */
function get_video_game_by_media($media_id) {
    $query = "SELECT * FROM video_game WHERE id = :media_id";
    return db_select_one($query, [':media_id' => $media_id]);
}

/**
 * Crée un nouveau jeux 
 */
function create_video_game($id, $editor, $platform, $age_requirement)
{
    $query = "INSERT INTO video_game (id, editor, platform, age_requirement) 
              VALUES (:id, :editor, :platform, :age_requirement)";

    return db_execute($query, [
        ':id' => $id,
        ':editor' => $editor,
        ':platform' => $platform,
        ':age_requirement' => $age_requirement
    ]);
}

/**
 * Met à jour un jeux
 */
function update_video_game($id, $editor, $platform, $age_requirement)
{
    $query = "UPDATE video_game 
              SET editor = :editor, platform = :platform, age_requirement = :age_requirement
              WHERE id = :id";

    return db_execute($query, [
        ':editor' => $editor,
        ':platform' => $platform,
        ':age_requirement' => $age_requirement,
        ':id' => $id
    ]);
}

/**
 * Supprime un jeux
 */
function delete_video_game($id)
{
    $query = "DELETE FROM video_game WHERE id = ?";
    return db_execute($query, [$id]);
}

/**
 * Récupère tous les jeux avec leurs infos média
 */
function get_all_video_games($limit = null, $offset = 0)
{
    $query = "SELECT vg.*, m.title, m.genre, m.description, m.stock_total, m.stock_available
              FROM video_game vg
              INNER JOIN media m ON vg.id = m.id
              ORDER BY m.created_at DESC";

    if ($limit !== null) {
        $query .= " LIMIT $offset, $limit";
    }

    return db_select($query);
}


/**
 * Compte le nombre total de jeux
 */
function count_video_games()
{
    $query = "SELECT COUNT(*) AS total FROM video_game";
    $row = db_select_one($query);
    return $row['total'] ?? 0;
}