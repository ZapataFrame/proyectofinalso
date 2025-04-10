<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Servicios</title>
    <?php include(VIEWS_PATH . "/Templates/styles.php"); ?>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <?php include VIEWS_PATH . "/Templates/sidebar.php"; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <?php include VIEWS_PATH . "/Templates/topbar.php"; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <?php
                    include VIEWS_PATH . '/Partials/page_heading.php';
                    page_heading([
                        'title' => 'Administración de Servicios',
                        'show_button' => true,
                        'button_text' => 'Add',
                        'button_icon' => 'fa-plus'
                    ]);
                    ?>

                    <!-- Status Grid -->
                    <div class="row mb-4">
                        <?php
                        include VIEWS_PATH . '/Partials/small_card.php';
                        small_card(['title' => 'Servicios Activos', 'value' => '8', 'color' => 'success', 'icon' => 'fa-server', 'trend' => 'up']);
                        small_card(['title' => 'En Advertencia', 'value' => '2', 'color' => 'warning', 'icon' => 'fa-exclamation-triangle']);
                        small_card(['title' => 'Servicios Caídos', 'value' => '1', 'color' => 'danger', 'icon' => 'fa-power-off']);
                        small_card(['title' => 'Uso de CPU', 'value' => '68%', 'color' => 'info', 'icon' => 'fa-microchip', 'show_progress' => true, 'progress_value' => 68]);
                        ?>
                    </div>

                </div>
                <!-- End of Main Content -->
            </div>

            <?php include VIEWS_PATH . "/Templates/footer.php"; ?>
        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php
    include VIEWS_PATH . "/Templates/scroll-to-top.php";
    include VIEWS_PATH . "/Templates/logout-modal.php";
    include VIEWS_PATH . "/Templates/scripts.php";
    ?>

</body>

</html>