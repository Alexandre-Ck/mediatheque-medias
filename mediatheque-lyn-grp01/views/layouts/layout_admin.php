<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Menu MVC</title>
    <link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .nav-admin {
            width: 270px;
            background-color: #3b83f7;
            
        }

        .ul-menu {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        .ul-menu>li {
            border-bottom: 1px solid #000;
        }

        .ul-menu>li>a {
            display: block;
            padding: 15px;
            color: black;
            text-decoration: none;
        }

        .ul-menu>li>a:hover {
            background-color: #2f6cd6;
            color: white;
        }

        /* sous-menu */
        .submenu {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: none;
            background-color: #333;
        }

        .submenu li a {
            display: block;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
        }

        .submenu li a:hover {
            background-color: #555;
        }

        /* ouvrir le sous-menu au survol */
        li:hover .submenu {
            display: block;
        }

        header {
            position: relative !important;
        }

        .corps {
            display: flex;
        }
    </style>
</head>

<body>


    <header class="header">
        <nav class="navbar">
            <div class="nav-brand">
                <a href="<?php echo url(); ?>"><?php echo APP_NAME; ?></a>
            </div>
            <ul class="nav-menu">
                <li><a href="<?php echo url(); ?>">Accueil</a></li>
                <li><a href="<?php echo url('home/about'); ?>">À propos</a></li>
                <li><a href="<?php echo url('home/contact'); ?>">Contact</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="<?php echo url('auth/logout'); ?>">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="<?php echo url('media/index'); ?>">Media</a></li>
                    <li><a href="<?php echo url('auth/login'); ?>">Connexion</a></li>
                    <li><a href="<?php echo url('auth/register'); ?>">Inscription</a></li>
                    <li><a href="<?php echo url('auth/forgot-password2'); ?>">Mot de passe oublié</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="corps">
        <nav class="nav-admin">
            <ul class="ul-menu">
                <li><a href="<?php echo url('admin/index'); ?>">Tableau de bord</a></li>
                <li><a href="<?php echo url('admin/users'); ?>">Gestion des utilisateurs</a></li>
                <li><a href="<?php echo url('admin/loan'); ?>">Historique des emprunts</a></li>
                <li>
                    <a href="#">Gestion des médias ▼</a>
                    <ul class="submenu">
                        <li><a href="<?php echo url('admin/stocks'); ?>">Gestion du stock</a></li>
                        <li><a href="<?php echo url('admin/medias'); ?>">Gestion des medias</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <main class="main-content">
            <?php flash_messages(); ?>
            <?php echo $content ?? ''; ?>
        </main>
    </div>



    <script src="<?php echo url('assets/js/app.js'); ?>"></script>
</body>

</html>