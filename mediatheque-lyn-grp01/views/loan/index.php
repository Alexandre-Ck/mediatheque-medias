<div class="container">
    <h1>Mes emprunts</h1>

    <?php if (empty($loans)): ?>
        <p>Vous n’avez aucun emprunt en cours.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Média</th>
                    <th>Date emprunt</th>
                    <th>Date retour prévue</th>
                    <th>Date retour effective</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($loans as $loan): ?>
                <tr>
                    <td><?= escape($loan['title']); ?></td>
                    <td><?= date('d/m/Y', strtotime($loan['loan_date'])); ?></td>
                    <td><?= date('d/m/Y', strtotime($loan['due_date'])); ?></td>
                    <td><?= $loan['return_date'] ? date('d/m/Y', strtotime($loan['return_date'])) : '-'; ?></td>
                    <td><?= $loan['status']; ?></td>
                    <td>
                        <?php if ($loan['status'] === 'en cours'): ?>
                            <a href="<?= url('loan/return/' . $loan['id']); ?>" 
                               class="btn btn-warning btn-sm"
                               onclick="return confirm('Voulez-vous vraiment rendre ce média ?');">
                               Rendre
                            </a>
                        <?php else: ?>
                            Ok
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<style>
    /* CONTAINER */
.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
    background-color: #f0f4f8; /* bleu très clair */
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.container h1 {
    font-size: 32px;
    margin-bottom: 25px;
    color: #1e293b; /* bleu foncé */
}

/* TABLE */
.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px; /* espace entre les lignes */
    background-color: transparent;
}

.table thead {
    display: none; /* pour mobile, on peut masquer */
}

.table th {
    padding: 12px 15px;
    text-align: left;
    font-weight: 700;
    color: #1e293b;
}

.table tbody td {
    padding: 12px 15px;
    background-color: #ffffff;
    border-radius: 8px;
    color: #374151;
    font-size: 15px;
    vertical-align: middle;
}

/* Alternance de couleurs pour lignes */
.table tbody tr:nth-child(even) td {
    background-color: #e6f0ff; /* bleu très clair */
}

/* STATUTS */
.table tbody td[data-label="Statut"] {
    text-transform: capitalize;
    font-weight: 600;
}
/* TABLE HEAD */
.table thead {
    display: table-header-group; /* afficher par défaut */
}

/* couleurs de statut */
.status-en-cours {
    background-color: #a7f3d0; /* vert doux */
    color: #065f46;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.status-retard {
    background-color: #fecaca; /* rouge doux */
    color: #991b1b;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

/* BOUTON RENDRE COMPACT */
.btn {
    display: inline-block;
    padding: 3px 8px;   /* très réduit */
    font-size: 12px;    /* plus petit */
    font-weight: 600;
    color: white;
    background-color: #6366f1; /* violet doux */
    border: none;
    border-radius: 4px; /* léger arrondi */
    text-decoration: none;
    cursor: pointer;
}

.btn:hover:not(:disabled) {
    background-color: #4f46e5;
}

.btn:disabled {
    background-color: #9ca3af;
    cursor: not-allowed;
}

/* RESPONSIVE */
@media screen and (max-width: 768px) {
    .table thead {
        display: none;
    }

    .table, .table tbody, .table tr, .table td {
        display: block;
        width: 100%;
    }

    .table tr {
        margin-bottom: 15px;
    }

    .table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
        margin-bottom: 8px;
    }

    .table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        text-align: left;
        font-weight: 700;
        color: #1e293b;
    }

    .table thead {
        display: none; /* masquer uniquement sur mobile */
    }
}

</style>


