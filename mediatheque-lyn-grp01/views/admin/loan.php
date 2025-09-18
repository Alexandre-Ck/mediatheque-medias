<style>
    .container {
        width: 90%;
        margin: 20px auto;
        font-family: Arial, sans-serif;
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px;
        border: 1px solid #ccc;
        text-align: center;
    }

    th {
        background: linear-gradient(#0b79d0, #064e8a);
        color: white;
    }

    tr:nth-child(even) {
        background: #f9f9f9;
    }

    .status-en-cours {
        color: #f59e0b;
        font-weight: bold;
    }

    .status-rendu {
        color: #10b981;
        font-weight: bold;
    }

    .status-retard {
        color: #ef4444;
        font-weight: bold;
    }
</style>

<div class="container">
    <h1>Historique des emprunts</h1>

    <?php if (!empty($loans)): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                   
                    <th>Média</th>
                    <th>Utilisateur</th>
                    <th>Date emprunt</th>
                    <th>Date retour prévue</th>
                    <th>Date retour effective</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($loans as $loan): ?>
                    <tr>
                        
                        <td><?= e($loan['media_title']); ?></td>
                        <td><?= e($loan['user_name']); ?></td>
                        <td><?= $loan['loan_date']; ?></td>
                        <td><?= $loan['due_date']; ?></td>
                        <td><?= $loan['return_date'] ?? '-'; ?></td>
                        <td class="status-<?= str_replace(' ', '-', $loan['status']); ?>">
                            <?= $loan['status']; ?>
                        </td>
                        <td> 
                            <?php if ($loan['status'] === 'en cours'): ?>
                                <a href="<?= url('admin/return_loan/' . $loan['id']); ?>" 
                                class="btn btn-warning btn-sm"
                                onclick="return confirm('Voulez-vous vraiment rendre ce média ?');">
                                Rendre
                                </a>
                            <?php elseif ($loan['status'] === 'retard'): ?>
                                X
                            <?php else: ?>
                                OK
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun emprunt trouvé.</p>
    <?php endif; ?>
</div>
