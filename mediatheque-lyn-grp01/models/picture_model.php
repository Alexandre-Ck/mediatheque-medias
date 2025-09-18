<?php
// Modèle pour les images

/**
 * Récupère toutes les images d’un média
 */
function get_pictures_by_media($media_id) {
    $query = "SELECT * FROM picture WHERE id_m = :media_id ORDER BY upload_date DESC";
    return db_select($query, [':media_id' => $media_id]);
}

/**
 * Ajoute une image à un média
 */
function add_picture($media_id, $path, $mime_type, $size, $width, $height) {
    $query = "INSERT INTO picture (id_m, path, mime_type, size, width, height, upload_date)
              VALUES (:media_id, :path, :mime_type, :size, :width, :height, NOW())";
    return db_execute($query, [
        ':media_id'  => $media_id,
        ':path'      => $path,
        ':mime_type' => $mime_type,
        ':size'      => $size,
        ':width'     => $width,
        ':height'    => $height
    ]);
}

/**
 * Supprime une image
 */
function delete_picture($id) {
    $query = "DELETE FROM picture WHERE id = :id";
    return db_execute($query, [':id' => $id]);
}
