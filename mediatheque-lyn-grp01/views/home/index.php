
<!-- TEST FILTRE -->
<!-- SECTION BARRE DE RECHERCHE -->
<section class="section-search">
    <div class="display-search">
<!-- action home/index c'est pour mettre les résultats de recherche sur home/index -->
        <form class="form-search" method="get" action="<?php echo url('home/index'); ?>">
            <label class="label-search" for="search">Recherche</label>
            <!-- value dans input c'est pour garder la recherche après submit -->
            <input type="search"id="search" name="search" placeholder="Recherche"
         value="<?php echo isset($search) ? e($search) : ''; ?>">
           <button type="submit" class="search-button">Recherche</button>
        </form>
        
            <!-- Filtres -->
        <form class="form-filtre" method="get" action="<?php echo url('home/index'); ?>">
            <details class="filtres">
                <summary>Filtres</summary>
                <div class="div-type">
                    <label for="type">Types</label>
                    <select name="type" id="type" >
                        <option value="">--Sélectionner--</option> 
    <!-- le code PHP c'est une opération ternaire c'est plus court que if else
    si la variable $type vaut exactement "book" ajoute l’attribut HTML "selected"
    pour que cette option apparaisse déjà choisie sinon n'affiche rien '' -->
                        <option value="book" <?php echo ($type === 'book')? 'selected' : ''; ?> >Livre</option> 
                        <option value="movie" <?php echo ($type === 'movie') ? 'selected' : ''; ?> >Film</option> 
                        <option value="video_game" <?php echo ($type === 'video_game') ? 'selected' : ''; ?>>Jeu</option> 
                    </select>
                </div>

                <div class="div-genre">
                    <label for="genre">Genre</label>
                    <select name="genre" id="genre" size="2">
                        <option value="">--Sélectionner--</option>
                        <option value="action" <?php echo ($genre === 'action') ? 'selected' : ''; ?> >Action</option>
                        <option value="fantastique" <?php echo ($genre === 'fantastique') ? 'selected' : ''; ?>>Fantastique</option>
                        <option value="science-fiction" <?php echo ($genre === 'science-fiction') ? 'selected' : ''; ?>>Science-fiction</option>
                        <option value="policier" <?php echo ($genre === 'policier') ? 'selected' : ''; ?> >Policier</option>
                        <option value="roman" <?php echo ($genre === 'roman') ? 'selected' : ''; ?> >Roman</option>
                        <option value="biographie" <?php echo ($genre === 'biographie') ? 'selected' : ''; ?> >Biographie</option>
                        <option value="drame" <?php echo ($genre === 'drame') ? 'selected' : ''; ?> >Drame</option>
                        <option value="comedie" <?php echo ($genre === 'comedie') ? 'selected' : ''; ?> >Comédie</option>
                        <option value="horreur" <?php echo ($genre === 'horreur') ? 'selected' : ''; ?> >Horreur</option>
                        <option value="animation" <?php echo ($genre === 'animation') ? 'selected' : ''; ?> >Animation</option>
                        <option value="aventure" <?php echo ($genre === 'aventure') ? 'selected' : ''; ?> >Aventure</option>
                        <option value="rpg" <?php echo ($genre === 'rpg') ? 'selected' : ''; ?> >RPG</option>
                        <option value="simulation" <?php echo ($genre === 'simulation') ? 'selected' : ''; ?> >Simulation</option>
                        <option value="sport" <?php echo ($genre === 'sport') ? 'selected' : ''; ?> >Sport</option>
                    </select>
                </div>

                <div class="dispo">
                    <label for="dispo">Disponibilité</label>
                    <select name="dispo">
                        <option value="">--Sélectionner--</option>
                        <option value="available" <?php echo ($dispo === 'available') ? 'selected' : ''; ?>>Disponible</option>
                        <!-- ça c'était pour emprunter mais je crois que j'ai mal compris 
                          la consigne donc j'ai mis en commentaire pour l'instant -->
                        <!-- <option value="borrows" <?php //echo ($dispo == 'borrows') ? 'selected' : ''; ?>>Emprunté</option> -->

                    </select>
                </div>
                <button type="submit" class="filtre-button">Entrer</button>
            </details>

        </form>
    </div>
</section>



<!-- SECTION CATALOGUE MEDIA -->
<section class="catalogue-media">
    <!-- <h1><//?php e($title); ?></h1> -->
    <?php if (!empty($medias)): ?>
        <div class="media-list">
            <?php foreach ($medias as $media): ?>
                <div class="media-card">
                    <?php if (!empty($media['cover'])): ?>
                        <img class="img-card" src="<?php echo url($media['cover']); ?>" alt="<?php e($media['title']); ?>" width="150">
                    <?php endif; ?>
                    <h2 class="marge-title"><?php e($media['title']); ?></h2>
                    <a class="lien" href="<?php echo url('media/detail/' . $media['id']); ?>">Voir détail</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Aucun média trouvé.</p>
    <?php endif; ?>
</section>





<!-- css à ajouter plus tard dans le fichier css -->
<style>
 /* PARTIE BARRE DE RECHERCHE */
#search {
    padding: 0.6rem 1rem;
    width: 25rem;
    border: 1px solid #ccc;
    border-radius: 0.4rem;
    box-shadow: 2px 2px 5px rgba(0,0,0,0.1); /* légère profondeur */
}

.label-search {
    visibility: hidden;
}

.search-button, .filtre-button, .lien {
    background-color: #3B83F7;
    color: white;
    font-weight: 600;
    border: none;
    padding: 0.7rem 1.2rem;
    cursor: pointer;
    border-radius: 0.5rem;
    transition: all 0.2s ease-in-out;
    text-align: center;
}

.search-button:hover, .filtre-button:hover, .lien:hover {
    background-color: #356ACF;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}


.form-search {
    display: flex;
    gap: 0.5rem;
}

.display-search {
    display: flex;
    justify-content: space-evenly;
    align-items: center;
    margin: 5% 0 10% 0;  
}

/* PARTIE FILTRES */
.filtres {
    padding: 0.6rem;
    border: 1px solid #000000ff;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    width: 10rem;
    border-radius: 0.4rem;
}

select {
    padding: 0.4rem;
    width: 100%;
}

.filtre-button {
    background-color: #3B83F7;
    color: white;
    font-weight: bold;
    border: none;
    padding: 0.5rem;
    cursor: pointer;
    margin-top: 1rem;
    border-radius: 0.4rem;
}

/* PARTIE MEDIA */
.media-list {
    display: flex; 
    flex-wrap: wrap; 
    gap: 2rem;
    justify-content: center;
    margin-bottom: 4rem;
}

.media-card {
    border: 1px solid #ddd; 
    padding: 1.2rem; 
    width: 28%; 
    box-sizing: border-box; 
    text-align: center;
    border-radius: 0.8rem; 
    background-color: #ffffff33;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.media-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.img-card {
    width: 150px; 
    height: 200px; 
    margin-bottom: 0.8rem;
    object-fit: cover;
}

.marge-title {
    margin-bottom: 1rem;
}


.lien {
    display: inline-block;
    background-color: #3B83F7;
    color: white;
    font-weight: 600;
    padding: 0.6rem 1.2rem;  /* plus de padding pour un bouton plus large */
    border-radius: 0.5rem;
    text-decoration: none;
    transition: all 0.2s ease-in-out;
    font-size: 0.95rem; /* légèrement plus grand pour lisibilité */
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.lien:hover {
    background-color: #356ACF;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}
/* RESPONSIVE */
@media screen and (max-width: 1024px) {
    .media-card { width: 45%; }
    #search { width: 20rem; }
}

@media screen and (max-width: 768px) {
    .media-card { width: 100%; }
    .form-search { flex-direction: column; gap: 0.5rem; }
    #search { width: 100%; }
}

</style>
<?php
