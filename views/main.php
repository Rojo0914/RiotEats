<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riot Eats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= url ?>assets/css/styles.css?v=4.6">
</head>
<body class="bg-riot text-white d-flex flex-column min-vh-100">
    
    <?php include_once("views/header/header.php"); ?>

    <main class="flex-grow-1">
        <?php include_once($view); ?>
    </main>

    <?php include_once("views/footer/footer.php"); ?>

    <!-- Bootstrap 5.3 JS Bundle (incluye Popper para dropdowns y navbar móvil) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>