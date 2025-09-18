<div class="container">


    <div class="image1">
        <?php foreach ($media['pictures'] as $picture): ?>
                <img src="<?php echo url($picture['path']); ?>" 
                    alt="<?php e($media['title']); ?>" 
                    width="200">
        <?php endforeach; ?>
    </div>

    <div class="content">
      
      <div class="item">
        <h1><?php e($media['title']); ?></h1>
          <?php if (!empty($media)): ?>
        <!-- <p>Type : <?php e($media['type']); ?></p> -->
        <p><b>Description : </b> <?php e($media['description']); ?></p>
        <p><b>Stock disponible : </b> <?php e($media['stock_available']); ?> / <?php e($media['stock_total']); ?></p>
        <?php if (!empty($movie)): ?>
        <p><b>Réalisateur : </b> <?php e($movie['director']); ?></p>
        <p><b>Durée : </b> <?php e($movie['duration_min']); ?></p>
        <p><b>Année: </b> <?php e($movie['release_year']); ?></p>
        <p><b>Classification : </b> <?php e($movie['classification']); ?></p>
        <?php elseif (!empty($book)): ?>
        <p><b> Auteur : </b> <?php e($book['author']); ?></p>
        <p><b> ISBN : </b> <?php e($book['isbn']); ?></p>
        <p><b>Nombre de page: </b> <?php e($book['page_count']); ?></p>
        <p><b>Année de publication : </b> <?php e($book['publication_year']); ?></p>
        <?php elseif (!empty($video_game)): ?>
        <p><b>Editeur : </b> <?php e($video_game['editor']); ?></p>
        <p><b> Plateforme : </b> <?php e($video_game['platform']); ?></p>
        <p> <b> Age: </b> <?php e($video_game['age_requirement']); ?></p>
       <?php endif; ?>
        
    <?php else: ?>
        <p>Aucun média trouvé.</p>
    <?php endif; ?>
      </div>

      
      <?php if ($media['stock_available'] > 0): ?>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="<?php echo url('loan/create/' . $media['id']); ?>" class="cta">Emprunter</a>
    <?php else: ?>
        <a href="<?php echo url('auth/login'); ?>" class="cta">Se connecter pour emprunter</a>
    <?php endif; ?>
<?php else: ?>
    <button class="cta" disabled>Indisponible</button>
<?php endif; ?>

      <br><br>
      <a class="lien-accueil" href="<?php echo url('home/index'); ?>">Retour à l'accueil</a>
    </div>
</div>





  <style>
   /* CONTAINER PRINCIPAL */
.container {
    display: flex;
    gap: 40px;
    justify-content: flex-start; /* aligner vers la gauche */
    margin: 40px auto;
    padding: 20px;
    background-color: #f5f5f5;
    border-radius: 10px;
    max-width: 1200px;
}

/* IMAGES */
.image1 {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.image1 img {
    width: 350px; /* image plus grande */
    height: 500px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    /* suppression des transitions et hover */
}

/* CONTENU */
.content {
    flex: 1;
    min-width: 300px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.item h1 {
    font-size: 28px;
    margin-bottom: 10px;
    color: #1e293b;
}

.item p {
    margin: 5px 0;
    font-size: 16px;
    line-height: 1.5;
    color: #374151;
}

.item b {
    color: #111827;
}

/* BOUTONS */
.cta {
    padding: 10px 20px; /* légèrement réduit */
    background-color: #3b82f6;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    width: fit-content;
    text-decoration: none;
    display: inline-block;
}

.cta:disabled {
    background-color: #9ca3af;
    cursor: not-allowed;
}

.lien-accueil {
    display: inline-block;
    padding: 10px 18px; /* légèrement réduit */
    background-color: #3b82f6;
    color: white;
    border-radius: 6px;
    font-weight: bold;
    text-decoration: none;
    text-align: center;
    width: fit-content;
}

/* RESPONSIVE */
@media screen and (max-width: 1024px) {
    .container {
        flex-direction: column;
        align-items: center;
    }
    .image1 img {
        width: 300px;
        height: 450px;
    }
}

@media screen and (max-width: 600px) {
    .image1 img {
        width: 200px;
        height: 300px;
    }
    .content {
        max-width: 100%;
        padding: 0 10px;
    }
}

   
  </style>
</head>