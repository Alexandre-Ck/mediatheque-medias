<div class="container">
    <h1><?php e($title); ?></h1>

    <a href="<?php echo url('admin/create'); ?>" class="btn btn-success mb-3">+ Ajouter un média</a>
    <?php if (!empty($medias)): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Genre</th>
                    <th>Stock dispo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medias as $media): ?>
                    <tr>
                        <td>
                            <?php if (!empty($media['cover'])): ?>
                                <img src="<?php echo url($media['cover']); ?>" alt="<?php e($media['title']); ?>" >
                            <?php else: ?>
                                img
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($media['title']); ?></td>
                        <td><?php echo ucfirst(e($media['type'])); ?></td>
                        <td><?php echo e($media['genre']); ?></td>
                        <td><?php echo e($media['stock_available']); ?>/<?php echo e($media['stock_total']); ?></td>
                        <td class="btn-action">
                            <a href="<?php echo url('media/detail/' . $media['id']); ?>" class="btn btn-info btn-sm">Voir</a>
                            <a href="<?php echo url('admin/update/' . $media['id']); ?>" class="btn btn-warning btn-sm">Modifier</a>
                            <a href="<?php echo url('admin/delete/' . $media['id']); ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer ce média ?');">Supprimer</a>

                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun média trouvé.</p>
    <?php endif; ?>
</div>




<style>
     .btn-action a {
        margin-left: 2px ;
        margin-right: 2px;
        margin-top: 6rem;
        margin-bottom: 5rem;
    }
    .container {
        width: 95%;
        max-width: 1200px;
        margin: 30px auto;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }

     h1 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 2rem;
    } 

    .btn {
        display: inline-block;
        padding: 8px 14px;
        font-size: 0.9rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
    }

    /* ajout class css  */
     .btn-action {
        display: flex;
        justify-content: space-between;

    } 

    .btn-success {
        background: #28a745;
        color: #fff;
        margin-bottom: 2rem;
    }

    .btn-success:hover {
        background: #218838;
    }

    .btn-info {
        background: #1a5c66;
        color: #fff;
    }

    .btn-info:hover {
        background: #117a8b;
    }

    .btn-warning {
        background: #ffc107;
        color: #212529;
    }

    .btn-warning:hover {
        background: #e0a800;
    }

    .btn-danger {
        background: #f4616f;
        color: #fff;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    .table thead {
        background: linear-gradient(135deg, #262d32);
        color: #fff;
        text-align: center;
    }

    .table th,
    .table td {
        padding: 14px;
        border-bottom: 1px solid #e0e0e0;
        text-align: center;
        vertical-align: middle;
        font-size: 0.95rem;
    }

    .table tbody tr:hover {
        background: #f7faff;
        transition: 0.3s;
    }

    .table img {
        width: 150px;
        height: 200px;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
    }
</style>