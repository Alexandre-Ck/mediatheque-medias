<div class="container">
    <h1><?php e($title); ?></h1>
    

    <!-- Barre de recherche -->
    <form method="get" action="" class="search-form" style="margin-bottom:1rem;">
        <label for="search" class="sr-only">Rechercher un média</label>
        <input type="text" id="search" name="search" 
               placeholder="Rechercher un média..."
               value="<?php e($search); ?>" style="padding:0.5rem; width:70%;">
        <button type="submit" style="padding:0.5rem 1rem;">Rechercher</button>
    </form>

    

    <hr>

    <?php if (!empty($medias)): ?>
        <div class="media-list" style="display:flex; flex-wrap:wrap; gap:1.5rem; justify-content:space-between;">
            <?php foreach ($medias as $media): ?>
                <div class="media-card" style="border:1px solid #ccc; padding:1rem; width:30%; box-sizing:border-box; text-align:center;">
                    <?php 
                        $cover = !empty($media['cover']) ? $media['cover'] : 'images/default-cover.png';
                    ?>
                    <img src="<?php echo url($cover); ?>" 
                         alt="<?php e($media['title']); ?>" 
                         style="width:100%; height:auto; margin-bottom:0.5rem;">
                    
                    <h2 style="font-size:1rem; margin:0.5rem 0;"><?php e($media['title']); ?></h2>
                    <p style="margin:0.25rem 0;">Type : <?php e($media['type']); ?></p>
                    <a href="<?php echo url('media/detail/' . $media['id']); ?>">Voir détail</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Aucun média trouvé.</p>
    <?php endif; ?>
</div>
