<div class="container">
    <h1><?= e($title) ?></h1>

    <table>
        <thead>
            <tr>
                <th>Média</th>
                <th>Type</th>
                <th>Nombre d'exemplaires disponibles</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($medias)): ?>
                <?php foreach ($medias as $media): ?>
                    <tr>
                        <td><?= e($media['title']) ?></td>
                        <td><?= e($media['type']) ?></td>
                        <td><?= e($media['stock_available']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">Aucun média trouvé</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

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
</style>
