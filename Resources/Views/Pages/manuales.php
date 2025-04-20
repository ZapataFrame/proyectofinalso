<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Manuales</title>
    <?php include(VIEWS_PATH . "/Templates/styles.php"); ?>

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
                        'title' => 'Manuales',
                        'show_button' => true,
                        'button_text' => 'Cambiar a Manual Técnico',
                        'button_color' => 'primary',
                        'button_icon' => 'fa-exchange-alt',
                        'button_onclick' => 'toggleManual()'
                    ]);
                    ?>
                    <div id="manualContainer">
                        <embed id="manualViewer" src="<?= BASE_PATH . '/documentos/Manual_Usuario.pdf' ?>"
                            type="application/pdf" class="w-100 border rounded" style="height: 90vh;" />
                    </div>

                </div>
                <!-- End of Main Content -->

                <?php include(VIEWS_PATH . "/Templates/footer.php"); ?>
            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <?php
        include(VIEWS_PATH . "/Templates/scroll-to-top.php");
        include(VIEWS_PATH . "/Templates/logout-modal.php");
        include(VIEWS_PATH . "/Templates/scripts.php");
        ?>
        <script src="<?= BASE_PATH . '/js/manuales/manuales.js' ?>"></script>
</body>

</html>