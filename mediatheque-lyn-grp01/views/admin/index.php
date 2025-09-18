<!DOCTYPE html>
<html lang="fr">

<head>
  <style>
    /* Global styles */

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f4f4;
    }

    h1 {
      color: #000000;
      font-size: 36px;
      text-align: center;
    }

    /* Main content */
    .main-content {
      padding: 20px;
    }

    /* Navbar */
    .navbar {
      display: flex;
      gap: 20px;
    }

    .navbar a {
      text-decoration: none;
      color: #333;
      font-weight: 500;
    }

    /* Dashboard grid */
    .dashboard {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    /* Cards */
    .card {
      padding: 40px;
      color: black;
      text-align: center;
      border-radius: 6px;
      font-size: 18px;
      font-weight: bold;
    }

    .card h3 {
      font-size: 32px;
      margin-bottom: 10px;
    }

    /* Card colors */
    .red {
      background: #e74c3c;
    }

    .blue {
      background: #3498db;
    }

    .green {
      background: #2ecc71;
    }

    .orange {
      background: #f39c12;
    }

    .teal {
      background: #16a085;
    }

    .gray {
      background: #7f8c8d;
    }

    /* Table styles */
    table.blueTable {
      border: 1px solid #a0a49d;
      background-color: #eeeeee;
      width: 65%;
      margin: 65px auto;
      text-align: right;
      border-collapse: collapse;
    }

    table.blueTable td,
    table.blueTable th {
      border: 1px solid #aaaaaa;
      padding: 3px 2px;
    }

    table.blueTable tbody td {
      font-size: 15px;
    }

    table.blueTable tr:nth-child(even) {
      background: #eeeeee;
    }

    table.blueTable thead {
      background: #1c6ea4;
      background: -moz-linear-gradient(top, #5592bb 0%, #327cad 66%, #1c6ea4 100%);
      background: -webkit-linear-gradient(top,
          #5592bb 0%,
          #327cad 66%,
          #1c6ea4 100%);
      background: linear-gradient(to bottom, #5592bb 0%, #327cad 66%, #1c6ea4 100%);
      border-bottom: 2px solid #444444;
    }

    table.blueTable thead th {
      font-size: 20px;
      font-weight: bold;
      color: #ffffff;
      border-left: 2px solid #d0e4f5;
    }

    table.blueTable thead th:first-child {
      border-left: none;
    }

    table.blueTable tfoot {
      font-size: 14px;
      font-weight: bold;
      color: #ffffff;
      background: #d0e4f5;
      background: -moz-linear-gradient(top, #dcebf7 0%, #d4e6f6 66%, #d0e4f5 100%);
      background: -webkit-linear-gradient(top,
          #dcebf7 0%,
          #d4e6f6 66%,
          #d0e4f5 100%);
      background: linear-gradient(to bottom, #dcebf7 0%, #d4e6f6 66%, #d0e4f5 100%);
      border-top: 2px solid #444444;
    }

    table.blueTable tfoot td {
      font-size: 14px;
    }

    table.blueTable tfoot .links {
      text-align: right;
    }

    table.blueTable tfoot .links a {
      background: #1c6ea4;
      color: #ffffff;
      padding: 2px 8px;
      border-radius: 5px;
    }
  </style>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="admin_style.css ">
  <title>Document</title>
</head>

<body>

  <h1>Tableau de bord</h1>

  <!-- Main content -->
  <main class="main-content">


    <!-- Dashboard cards -->
    <section class="dashboard">
      <div class="card red">
        <h3><?php echo e($total_books ?? 0); ?></h3>
        <p>Nombre total livres</p>
      </div>
      <div class="card blue">
        <h3><?php echo e($total_movies ?? 0); ?></h3>
        <p>Nombre total films</p>
      </div>
      <div class="card green">
        <h3><?php echo e($total_video_games ?? 0); ?></h3>
        <p>Nombre total jeux</p>
      </div>
      <div class="card orange">
        <h3><?php echo e($total_loans ?? 0); ?></h3>
        <p>Emprunts en cours</p>
      </div>
      <div class="card teal">
        <h3><?php echo e($total_loans_late ?? 0); ?></h3>
        <p>Emprunt en retard</p>
      </div>
      <div class="card gray">
        <h3><?php echo e($total_users ?? 0); ?></h3>
        <p>Utilisateurs inscrit</p>
      </div>
    </section>
  </main>








</body>

</html>