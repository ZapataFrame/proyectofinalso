<?php
use Config\Terminal;
?><!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Consola</title>
    <?php include(VIEWS_PATH . "/Templates/styles.php"); ?>
    <link href="css/terminal.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <?php include(VIEWS_PATH . "/Templates/sidebar.php"); ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <?php include(VIEWS_PATH . "/Templates/topbar.php"); ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <?php
                    include VIEWS_PATH . '/Partials/page_heading.php';
                    page_heading([
                        'title' => 'Consola',
                        'show_button' => false
                    ]);
                    ?>

                    <section class="terminal-container">
                        <div class="terminal scanlines">
                            <div class="output-section" id="output-terminal"><?= Terminal::START_URL ?> $
                            </div>
                            <div class="input-section">
                                <input id="input-terminal" oninput="onChange_handler()"
                                    onkeypress="keypress_handler(event)" onkeydown="keydown_handler(event)" type="text"
                                    placeholder="Ingresar comando. . .">
                            </div>
                        </div>
                    </section>

                </div>
                <!-- End of Main Content -->

                <?php include_once(VIEWS_PATH . "/Templates/footer.php"); ?>
            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <?php
        include_once(VIEWS_PATH . "/Templates/scroll-to-top.php");
        include_once(VIEWS_PATH . "/Templates/logout-modal.php");
        include_once(VIEWS_PATH . "/Templates/scripts.php");
        ?>

        <script>
            var BASE_PATH = "<?= BASE_PATH ?>"
            var TERMINAL_START_URL = "<?= Terminal::START_URL ?>";
        </script>

        <script src="<?= BASE_PATH . '/js/terminal/models/Historial.js' ?>"></script>
        <script src="<?= BASE_PATH . '/js/terminal/terminal.js' ?>"></script>

</body>

</html>