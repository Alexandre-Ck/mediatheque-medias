<?php
session_start();
require_once __DIR__ . '/../models/loan_model.php';
require_once __DIR__ . '/../models/media_model.php';
require_once __DIR__ . '/../models/picture_model.php';

/**
 *Liste des emprunts de l’utilisateur
 */

function loan_index() {
    if (!isset($_SESSION['user_id'])) {
        set_flash('error', 'Vous devez être connecté.');
        redirect('auth/login');
    }

    $id_u = $_SESSION['user_id'];
    $loans = get_loans_by_user($id_u);

    $data = ['title' => 'Mes emprunts', 'loans' => $loans];
    load_view_with_layout('loan/index', $data);
}

/**
 *Créer un emprunt
 */

function loan_create($id_m) {
    if (!isset($_SESSION['user_id'])) {
        set_flash('error', 'Vous devez être connecté.');
        redirect('auth/login');
    }

    $id_u = $_SESSION['user_id'];
    $media = get_media_by_id($id_m);

    if (!$media || $media['stock_available'] <= 0) {
        set_flash('error', 'Ce média n’est pas disponible.');
        redirect('media/show/' . $id_m);
    }

    if (count_active_loans($id_u) >= 3) {
        set_flash('error', 'Vous avez déjà 3 emprunts en cours.');
        redirect('loan/index');
    }

    $loan_date = date('Y-m-d');
    $due_date  = date('Y-m-d', strtotime('+14 days'));

    if (create_loan($id_u, $id_m, $loan_date, $due_date)) {
        update_media_stock($id_m, -1);
        set_flash('success', 'Emprunt enregistré.');
        redirect('loan/index');
    } else {
        set_flash('error', 'Impossible de créer l’emprunt.');
        redirect('media/show/' . $id_m);
    }
}

/**
 *Retourner un emprunt
 */

function loan_return($id) {
    if (!isset($_SESSION['user_id'])) {
        set_flash('error', 'Vous devez être connecté.');
        redirect('auth/login');
    }

    $loan = get_loan_by_id($id);
    if (!$loan || $loan['id_u'] != $_SESSION['user_id']) {
        set_flash('error', 'Emprunt introuvable ou non autorisé.');
        redirect('loan/index');
    }

    if (update_loan_return($id, date('Y-m-d'))) {
        update_media_stock($loan['id_m'], +1);
        set_flash('success', 'Média rendu avec succès.');
    } else {
        set_flash('error', 'Erreur lors du retour.');
    }

    redirect('loan/index');
}
