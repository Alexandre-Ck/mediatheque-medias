<?php
// Modèle pour les médias

/**
 * Récupère un média par id avec toutes ses images
 */
function get_media_by_id($id) {
    $query = "SELECT * FROM media WHERE id = :id LIMIT 1";
    $media = db_select_one($query, [':id' => $id]);
    if ($media) {
        $media['pictures'] = get_pictures_by_media($id);
        
    }
    return $media;
}


/**
 * Crée un nouveau média
 */
function create_media($title, $type, $genre, $description, $stock_total, $stock_available) {
    $query = "INSERT INTO media (title, type, genre, description, stock_total, stock_available, created_at) 
              VALUES (:title, :type, :genre, :description, :stock_total, :stock_available, NOW())";
    
    if (db_execute($query, [
        ':title' => $title,
        ':type' => $type,
        ':genre' => $genre,
        ':description' => $description,
        ':stock_total' => $stock_total,
        ':stock_available' => $stock_available
    ])) {
        return db_last_insert_id();
    }
    
    return false;
}

/**
 * Met à jour un média
 */
function update_media($id, $title, $type, $genre, $description, $stock_total, $stock_available) {
    $query = "UPDATE media 
              SET title = :title, type = :type, genre = :genre, description = :description, 
                  stock_total = :stock_total, stock_available = :stock_available, updated_at = NOW() 
              WHERE id = :id";
    
    return db_execute($query, [
        ':title' => $title,
        ':type' => $type,
        ':genre' => $genre,
        ':description' => $description,
        ':stock_total' => $stock_total,
        ':stock_available' => $stock_available,
        ':id' => $id
    ]);
}

/**
 * Supprime un media
 */
function delete_media($id) {
    $query = "DELETE FROM media WHERE id = ?";
    return db_execute($query, [$id]);
}



/**
 * Récupère tous les médias avec une image de couverture
 */
function get_all_medias($limit = null, $offset = 0) {
    $query = "SELECT m.*, 
                     (SELECT path FROM picture WHERE id_m = m.id LIMIT 1) AS cover
              FROM media m
              ORDER BY created_at DESC";

    if ($limit !== null) {
        $query .= " LIMIT :offset, :limit";
        return db_select($query, [':offset' => $offset, ':limit' => $limit]);
    }

    return db_select($query);
}




/**
 * Compte le nombre total de médias
 */
function count_media() {
    $query = "SELECT COUNT(*) as total FROM media";
    $result = db_select_one($query);
    return $result['total'] ?? 0;
}

/**
 * Vérifie si un titre existe déjà
 */
function media_title_exists($title, $exclude_id = null) {
    $query = "SELECT COUNT(*) as count FROM media WHERE title = :title";
    $params = [':title' => $title];
    
    if ($exclude_id) {
        $query .= " AND id != :id";
        $params[':id'] = $exclude_id;
    }
    
    $result = db_select_one($query, $params);
    return $result['count'] > 0;
}





// Recherche et filtre
// fonction qui cherche des médias avec plusieurs filtres 
function search_medias_with_filters($search = '', $type = '', $genre = '', $dispo = '') {
// $query contien la requete sql
// sélectionne tous les médias et une image de couverture
    $query = "SELECT m.*, 
    (SELECT path FROM picture WHERE id_m = m.id LIMIT 1) AS cover
    FROM media m 
    -- ajoute plusieurs conditions dynamiquement c'est pour les filtres
    WHERE 1=1"; 

// prépare un tableau vide qui contiendra les valeurs à remplacer dans la requête sql
    $params = [];

// filtre recherche par titre
// si l'utilisateur a entré quelque chose dans la barre de recherche 
if (!empty($search)) {
// $query .= " AND m.title LIKE :search"; ajoute la condition SQL dans la requête
     $query .= " AND m.title LIKE :search";
// définit la valeur qui sera mise à la place de :search
    $params[':search'] = "%". $search . "%";
}

// filtre type
// si l’utilisateur a choisi un type
if (!empty($type)) {
// alors ajoute une condition à la requête 
// le type du média doit être celui choisi
        $query .= " AND m.type = :type";
// stocke la valeur choisie dans le tableau des paramètres
// par exemple  si $type = book alors dans la requête SQL type sera remplacé par book
        $params[':type'] = $type;
}

// filtre genre
if (!empty($genre)) {
        $query .= " AND m.genre = :genre";
        $params[':genre'] = $genre;
 }

// filtre disponibilité 
// si stock est supérieur > c'est dispo 
// si stock = 0 c'est emprunté
if (!empty($dispo)) {
// si l’utilisateur a choisi disponible
    if ($dispo === 'available') {
// ça ajoute un filtre stock_available supérieur > 0 donc dispo
        $query .= " AND m.stock_available > 0";
    } 
// ça c'était pour emprunter mais je crois que j'ai mal compris 
// la consigne donc j'ai mis en commentaire pour l'instant
//     elseif ($dispo === 'borrows') {
// filtre les médias empruntés
//          $query .= " AND m.stock_available = 0";
// }
}
// exécute la requête SQL en passant la requête et les paramètres
    return db_select($query, $params);
}
// FIN filtre et recherche


function update_media_stock($id_m, $delta) {
    $query = "UPDATE media SET stock_available = stock_available + :delta WHERE id = :id";
    return db_execute($query, [':delta' => $delta, ':id' => $id_m]);
}





