
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Framework Modular PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #173f75;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            display: flex;
            min-height: 400px;
        }

        main {
            flex: 1;
            padding: 25px;
            background-color: white;
        }
    </style>
</head>
<body>

<header>
    <h2>Framework Modular PHP</h2>
    <p>Praktikum PHP OOP</p>
</header>

<div class="container">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <main>
