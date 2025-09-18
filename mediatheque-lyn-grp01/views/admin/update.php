<div class="container">
    <h1>Modifier le média</h1>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

        <div class="form-group">
            <label for="title">Titre</label>
            <input type="text" id="title" name="title" required
                   value="<?php echo e(post('title', $media['title'])); ?>">
        </div>

        <div class="form-group">
            <label for="type">Type</label>
            <select id="type" name="type" required>
                <option value="">-- Sélectionner --</option>
                <option value="movie" <?php echo (post('type', $media['type']) == 'movie') ? 'selected' : ''; ?>>Film</option>
                <option value="book" <?php echo (post('type', $media['type']) == 'book') ? 'selected' : ''; ?>>Livre</option>
                <option value="video_game" <?php echo (post('type', $media['type']) == 'video_game') ? 'selected' : ''; ?>>Jeu vidéo</option>
            </select>
        </div>

        <div class="form-group">
            <label for="genre">Genre</label>
            <input type="text" id="genre" name="genre"
                   value="<?php echo e(post('genre', $media['genre'])); ?>">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo e(post('description', $media['description'])); ?></textarea>
        </div>

        <div class="form-group">
            <label for="stock_total">Stock total</label>
            <input type="number" id="stock_total" name="stock_total" required
                   value="<?php echo e(post('stock_total', $media['stock_total'])); ?>">
        </div>

        <div class="form-group">
            <label for="stock_available">Stock disponible</label>
            <input type="number" id="stock_available" name="stock_available" required
                   value="<?php echo e(post('stock_available', $media['stock_available'])); ?>">
        </div>

        <?php $type = post('type', $media['type']); ?>

        <?php if ($type === 'movie'): ?>
            <?php $movie = get_movie_by_media($media['id']); ?>
            <div class="form-group">
                <label for="director">Réalisateur</label>
                <input type="text" id="director" name="director"
                       value="<?php echo e(post('director', $movie['director'] ?? '')); ?>">
            </div>
            <div class="form-group">
                <label for="duration_min">Durée minutes</label>
                <input type="number" id="duration_min" name="duration_min"
                       value="<?php echo e(post('duration_min', $movie['duration_min'] ?? '')); ?>">
            </div>
            <div class="form-group">
                <label for="release_year">Année de sortie</label>
                <input type="number" id="release_year" name="release_year"
                       value="<?php echo e(post('release_year', $movie['release_year'] ?? '')); ?>">
            </div>
            <div class="form-group">
                <label for="classification">Classification</label>
                <input type="text" id="classification" name="classification"
                       value="<?php echo e(post('classification', $movie['classification'] ?? '')); ?>">
            </div>

        <?php elseif ($type === 'book'): ?>
            <?php $book = get_book_by_media($media['id']); ?>
            <div class="form-group">
                <label for="author">Auteur</label>
                <input type="text" id="author" name="author"
                       value="<?php echo e(post('author', $book['author'] ?? '')); ?>">
            </div>
            <div class="form-group">
                <label for="page_count">Nombre de pages</label>
                <input type="number" id="page_count" name="page_count"
                       value="<?php echo e(post('page_count', $book['page_count'] ?? '')); ?>">
            </div>
            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn"
                       value="<?php echo e(post('isbn', $book['isbn'] ?? '')); ?>">
            </div>
            <div class="form-group">
                <label for="publication_year">Année de Publication</label>
                <input type="number" id="publication_year" name="publication_year"
                       value="<?php echo e(post('publication_year', $book['publication_year'] ?? '')); ?>">
            </div>

        <?php elseif ($type === 'video_game'): ?>
            <?php $game = get_video_game_by_media($media['id']); ?>
            <div class="form-group">
                <label for="editor">Editeur</label>
                <input type="text" id="editor" name="editor"
                       value="<?php echo e(post('editor', $game['editor'] ?? '')); ?>">
            </div>
            <div class="form-group">
                <label for="platform">Plateforme</label>
                <input type="text" id="platform" name="platform"
                       value="<?php echo e(post('platform', $game['platform'] ?? '')); ?>">
            </div>
            <div class="form-group">
                <label for="age_requirement">Age requis</label>
                <input type="number" id="age_requirement" name="age_requirement"
                       value="<?php echo e(post('age_requirement', $game['age_requirement'] ?? '')); ?>">
            </div>
          
        <?php endif; ?>

        <div class="form-group">
            <label for="file">Télécharger une image</label>
            <input type="file" id="file" name="file">
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="<?php echo url('admin/medias'); ?>" class="btn btn-secondary">Annuler</a>
    </form>
</div>
