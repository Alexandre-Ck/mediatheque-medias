<style>
  
       .container {
        width: 90%;
        margin: 20px auto;
        font-family: Arial, sans-serif;
    }
    .btn-suppr{
    padding: 8px;
      background-color: #3b82f6;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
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
</style>
<div class="container">
    <h1><?php e($title); ?></h1>
    <a href="<?php echo url('admin/create_user'); ?>" class="btn btn-success mb-3">+ Ajouter un utilisateur</a>

    <!-- <p>Total utilisateurs : <?php // echo e($total_users ?? 0); ?></p> -->


    <?php if (!empty($users)): ?>
        <table class="table table-striped table-bordered">
            <thead class="thead_user">
                <tr class="tr_user">
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    
                    <tr class="tr-info">

                        <td class="info"><?php echo e($user['name']); ?></td>
                        <td class="info"><?php echo e($user['email']); ?></td>
                        <td>
                            <a href="<?php echo url('admin/delete/' . $user['id']); ?>" class="btn-suppr"
                                onclick="return confirm('Supprimer l'utilisateur ?');">Supprimer</a>

                        </td>
                    </tr>
    
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun utilisateur trouvé.</p>
    <?php endif; ?>
</div>