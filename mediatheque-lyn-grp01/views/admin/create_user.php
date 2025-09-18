<div class="container">
    <h1>Ajouter un utilisateur</h1>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
        
        <div class="form-group">
            <label for="name">Nom complet</label>
            <input type="text" id="name" name="name" required 
                   value="<?php echo escape(post('name', '')); ?>"
                   placeholder="Votre nom complet">
        </div>
        
        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required 
                   value="<?php echo escape(post('email', '')); ?>"
                   placeholder="votre@email.com">
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required
                   placeholder="Au moins 8 caractères">
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirmer le mot de passe</label>
            <input type="password" id="confirm_password" name="confirm_password" required
                   placeholder="Confirmez votre mot de passe">
        </div>

        <div class="form-group">
            <label for="role">Rôle</label>
            <select id="role" name="role" required>
                <option value="user" <?php echo post('role') === 'user' ? 'selected' : ''; ?>>Utilisateur</option>
                <option value="admin" <?php echo post('role') === 'admin' ? 'selected' : ''; ?>>Administrateur</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="<?php echo url('admin/users'); ?>" class="btn btn-secondary">Annuler</a>
    </form>
</div>
