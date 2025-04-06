<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Consola</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="../assets/img/undraw_rocket.svg" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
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
                            <div class="output-section" id="output-terminal"><?php echo '$TERMINAL_START_URL' ?> $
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

                <?php include("../templates/footer.php"); ?>
            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <?php
        include_once(VIEWS_PATH . "/Templates/scroll-to-top.php");
        include_once(VIEWS_PATH . "/Templates/logout-modal.php");
        include_once(VIEWS_PATH . "/Templates/scripts.php");
        ?>
        <script src="js/terminal/models/Historial.js"></script>
        <script src="js/terminal/terminal.js"></script>

</body>

</html>