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
                    ]);
                    ?>

                    <?php include VIEWS_PATH . '/Partials/card.php' ?>
                    <?php include VIEWS_PATH . '/Partials/small_card.php'; ?>
                    <!-- Status -->
                    <div class="row mb-4">
                        <?php
                        small_card(['title' => 'Servicios Activos', 'value' => '8', 'color' => 'success', 'icon' => 'fa-server', 'trend' => 'up']);
                        small_card(['title' => 'En Advertencia', 'value' => '2', 'color' => 'warning', 'icon' => 'fa-exclamation-triangle']);
                        small_card(['title' => 'Servicios Caídos', 'value' => '1', 'color' => 'danger', 'icon' => 'fa-power-off']);
                        small_card(['title' => 'Uso de CPU', 'value' => '68%', 'color' => 'info', 'icon' => 'fa-microchip', 'show_progress' => true, 'progress_value' => 68]);
                        ?>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => "<i class='fas fa-server'></i> Apache2",
                                'dropdown' => true,
                                'dropdown_header' => 'Acciones',
                                'dropdown_items' => [
                                    ['name' => '<i class="fas fa-power-off"></i> Iniciar', 'onclick' => 'controlServicio("apache2", "start")'],
                                    ['name' => '<i class="fas fa-stop"></i> Detener', 'onclick' => 'controlServicio("apache2", "stop")'],
                                    ['name' => '<i class="fas fa-sync-alt"></i> Reiniciar', 'onclick' => 'controlServicio("apache2", "restart")'],
                                    ['name' => '<i class="fas fa-redo"></i> Recargar', 'onclick' => 'controlServicio("apache2", "reload")'],
                                ],
                                'body' => "
                                    <div class='service-stats'>
                                        <p><i class='fas fa-info-circle'></i> <strong>Estado:</strong> <span id='apache2_status' class='badge badge-{$servicios['apache2']['color']}'>{$servicios['apache2']['status']}</span></p>
                                        <p><i class='fas fa-code-branch'></i> <strong>Versión:</strong> <span id='apache2_version'>{$servicios['apache2']['version']}</span></p>
                                        <p><i class='fas fa-clock'></i> <strong>Uptime:</strong> <span id='apache2_uptime'>2 días 5h</span></p>
                                        <p><i class='fas fa-memory'></i> <strong>RAM:</strong> <span id='apache2_ram'>120 MB</span></p>
                                    </div>"
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => "<i class='fas fa-database'></i> MySQL",
                                'dropdown' => true,
                                'dropdown_header' => 'Acciones',
                                'dropdown_items' => [
                                    ['name' => '<i class="fas fa-power-off"></i> Iniciar', 'onclick' => 'controlServicio("mysql", "start")'],
                                    ['name' => '<i class="fas fa-stop"></i> Detener', 'onclick' => 'controlServicio("mysql", "stop")'],
                                    ['name' => '<i class="fas fa-sync-alt"></i> Reiniciar', 'onclick' => 'controlServicio("mysql", "restart")'],
                                ],
                                'body' => "
                                    <div class='service-stats'>
                                        <p><i class='fas fa-info-circle'></i> <strong>Estado:</strong> <span id='mysql_status' class='badge badge-{$servicios['mysql']['color']}'>{$servicios['mysql']['status']}</span></p>
                                        <p><i class='fas fa-code-branch'></i> <strong>Versión:</strong> <span id='mysql_version'>MySQL 8.0.30</span></p>
                                        <p><i class='fas fa-clock'></i> <strong>Uptime:</strong> <span id='mysql_uptime'>7 días 12h</span></p>
                                        <p><i class='fas fa-plug'></i> <strong>Conexiones:</strong> <span id='mysql_connections'>24 activas</span></p>
                                    </div>"
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => "<i class='fas fa-file'></i> FTP",
                                'dropdown' => true,
                                'dropdown_header' => 'Acciones',
                                'dropdown_items' => [
                                    ['name' => '<i class="fas fa-power-off"></i> Iniciar', 'onclick' => 'controlServicio("ftp", "start")'],
                                    ['name' => '<i class="fas fa-stop"></i> Detener', 'onclick' => 'controlServicio("ftp", "stop")'],
                                ],
                                'body' => "
                                    <div class='service-stats'>
                                        <p><i class='fas fa-info-circle'></i> <strong>Estado:</strong> <span id='ftp_status' class='badge badge-{$servicios['ftp']['color']}'>{$servicios['ftp']['status']}</span></p>
                                        <p><i class='fas fa-code-branch'></i> <strong>Versión:</strong> <span id='ftp_version'>MySQL 8.0.30</span></p>
                                        <p><i class='fas fa-clock'></i> <strong>Uptime:</strong> <span id='ftp_uptime'>7 días 12h</span></p>
                                    </div>"
                            ]);
                            ?>
                        </div>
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