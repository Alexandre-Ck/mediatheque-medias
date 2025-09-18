<?php

/**
 *Récupérer un emprunt par id
 */

function get_loan_by_id($id) {
    $query = "SELECT l.*, u.name AS user_name, m.title AS media_title
              FROM loan l
              INNER JOIN users u ON l.id_u = u.id
              INNER JOIN media m ON l.id_m = m.id
              WHERE l.id = :id
              LIMIT 1";
    return db_select_one($query, [':id' => $id]);
}

/**
 * Récupère tous les emprunts (pour admin) avec infos utilisateur et média
 */
function get_all_loans() {
    $query = "SELECT l.*, u.name AS user_name, m.title AS media_title
              FROM loan l
              INNER JOIN users u ON l.id_u = u.id
              INNER JOIN media m ON l.id_m = m.id
              ORDER BY l.loan_date DESC";
    return db_select($query);
}

/**
 *Récupérer tous les emprunts d’un utilisateur
 */

function get_loans_by_user($id_u) {
    $query = "SELECT l.*, m.title
              FROM loan l
              INNER JOIN media m ON l.id_m = m.id
              WHERE l.id_u = :id_u
              ORDER BY l.loan_date DESC";
    return db_select($query, [':id_u' => $id_u]);
}

/**
 *Compter les emprunts actifs d’un utilisateur
 */

function count_active_loans($id_u) {
    $query = "SELECT COUNT(*) AS total 
              FROM loan 
              WHERE id_u = :id_u AND status = 'en cours'";
    $row = db_select_one($query, [':id_u' => $id_u]);
    return $row['total'] ?? 0;
}

/**
 *Créer un emprunt
 */

function create_loan($id_u, $id_m, $loan_date, $due_date, $status = 'en cours') {
    $query = "INSERT INTO loan (id_u, id_m, loan_date, due_date, status) 
              VALUES (:id_u, :id_m, :loan_date, :due_date, :status)";
    
    return db_execute($query, [
        ':id_u'      => $id_u,
        ':id_m'      => $id_m,
        ':loan_date' => $loan_date,
        ':due_date'  => $due_date,
        ':status'    => $status
    ]);
}

/**
 *Retourner un emprunt
 */

function update_loan_return($id, $return_date, $status = 'rendu') {
    $query = "UPDATE loan 
              SET return_date = :return_date, status = :status
              WHERE id = :id";
    return db_execute($query, [
        ':return_date' => $return_date,
        ':status' => $status,
        ':id' => $id
    ]);
}


/**
 * Compte le nombre total d'emprunts
 */
function count_loans() {
    $query = "SELECT COUNT(*) as total FROM loan";
    $result = db_select_one($query);
    return $result['total'] ?? 0;
}

/**
 * Compte le nombre d'emprunts en retard
 */
function count_late_loans() {
    $today = date('Y-m-d');
    $query = "SELECT COUNT(*) as total 
              FROM loan 
              WHERE status = 'retard' OR (status = 'en cours' AND due_date < :today)";
    $result = db_select_one($query, [':today' => $today]);
    return $result['total'] ?? 0;
}

