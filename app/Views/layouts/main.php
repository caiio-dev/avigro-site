<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($title ?? 'AVIGRO', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </title>


    <!-- ========================================
         GOOGLE FONTS
    ======================================== -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- ========================================
         CSS GLOBAL
    ======================================== -->

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/style.css?v=2">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/navbar.css?v=5">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/privacidade.css">
    <!-- ========================================
         ANIMAÇÕES
    ======================================== -->

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/animations.css">


    <!-- ========================================
         HOME
    ======================================== -->

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/hero.css?v=5">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/about.css?v=5">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/stats.css">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/differentials.css">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/chicken-map.css?v=5">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/receitas.css">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/receitas-page.css">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/products.css">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/social.css?v=5">


    <!-- ========================================
         PÁGINAS INTERNAS
    ======================================== -->

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/empresa.css?v=5">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/carreiras.css?v=5">

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/produtos-page.css">


    <!-- ========================================
         FOOTER
    ======================================== -->

    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/footer.css">


    <!-- ========================================
         FONT AWESOME
    ======================================== -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>


<body>


    <!-- ========================================
         NAVBAR
    ======================================== -->

    <?php
    require_once __DIR__ . '/../partials/navbar.php';
    ?>


    <!-- ========================================
         CONTEÚDO
    ======================================== -->

    <main>

        <?= $content ?>

    </main>


    <!-- ========================================
         FOOTER
    ======================================== -->

    <?php
    require_once __DIR__ . '/../partials/footer.php';
    ?>


    <!-- ========================================
         JAVASCRIPT
    ======================================== -->

    <script
        src="<?= AppUrl::basePath() ?>/assets/js/chicken-map.js?v=2">
    </script>


    <script
        src="<?= AppUrl::basePath() ?>/assets/js/navbar.js?v=5">
    </script>


    <script
        src="<?= AppUrl::basePath() ?>/assets/js/products.js">
    </script>

    <script src="<?= AppUrl::basePath() ?>/assets/js/privacidade.js"></script>

    <script src="<?= AppUrl::basePath() ?>/assets/js/carreiras.js"></script>


    <!-- ========================================
         ANIMAÇÕES
    ======================================== -->

    <script
        src="<?= AppUrl::basePath() ?>/assets/js/animations.js">
    </script>


    <!-- ========================================
         PRODUTOS
    ======================================== -->

    <script
        src="<?= AppUrl::basePath() ?>/assets/js/produtos-page.js">
    </script>


    <!-- ========================================
         RECEITAS
    ======================================== -->

    <script
        src="<?= AppUrl::basePath() ?>/assets/js/receitas-page.js">
    </script>


</body>

</html>
