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

                    <div class="row mb-4">
                        <?php
                        small_card([
                            'title' => 'Servicios Totales',
                            'value' => "{$servicios['stats']['total']}",
                            'color' => 'primary',
                            'icon' => 'fa-server',
                            'trend' => 'up'
                        ]);

                        small_card([
                            'title' => 'Servicios Activos',
                            'value' => "{$servicios['stats']['active']}",
                            'color' => 'success',
                            'icon' => 'fa-check-circle'  // Icono de verificación para activos
                        ]);

                        small_card([
                            'title' => 'Servicios Inactivos',
                            'value' => "{$servicios['stats']['inactive']}",
                            'color' => 'danger',
                            'icon' => 'fa-times-circle'  // Icono de "X" para inactivos
                        ]);

                        small_card([
                            'title' => 'Memoria Consumida',
                            'value' => round($servicios['stats']['memory'], 2) . " MB",
                            'color' => 'info',
                            'icon' => 'fa-memory'  // Icono específico de memoria
                        ]);
                        ?>
                    </div>
                    <div class="row mb-4">
                        <!-- Apache2 -->
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => '<i class="fas fa-server"></i> Apache2 <span class="badge badge-' . $servicios['apache2']['color'] . '">' . $servicios['apache2']['status'] . '</span>',
                                'dropdown' => true,
                                'dropdown_header' => 'Acciones',
                                'dropdown_items' => [
                                    ['name' => '<i class="fas fa-power-off"></i> Iniciar', 'onclick' => 'controlServicio("apache2", "start")'],
                                    ['name' => '<i class="fas fa-stop"></i> Detener', 'onclick' => 'controlServicio("apache2", "stop")'],
                                    ['name' => '<i class="fas fa-sync-alt"></i> Reiniciar', 'onclick' => 'controlServicio("apache2", "restart")'],
                                    ['name' => '<i class="fas fa-redo"></i> Recargar', 'onclick' => 'controlServicio("apache2", "reload")']
                                ],
                                'body' => '
                <div class="service-stats">
                    <p><i class="fas fa-tasks"></i> <strong>Status:</strong> ' . $servicios['apache2']['status_detail'] . '</p>
                    <p><i class="fas fa-info-circle"></i> <strong>Descripción:</strong> ' . $servicios['apache2']['description'] . '</p>
                    <p><i class="fas fa-clock"></i> <strong>Uptime:</strong> ' . $servicios['apache2']['uptime'] . '</p>
                    <p><i class="fas fa-memory"></i> <strong>RAM:</strong> ' . $servicios['apache2']['memory'] . ' MB</p>
                </div>'
                            ]);
                            ?>
                        </div>

                        <!-- MySQL -->
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => '<i class="fas fa-database"></i> MySQL <span class="badge badge-' . $servicios['mysql']['color'] . '">' . $servicios['mysql']['status'] . '</span>',
                                'dropdown' => true,
                                'dropdown_header' => 'Acciones',
                                'dropdown_items' => [
                                    ['name' => '<i class="fas fa-power-off"></i> Iniciar', 'onclick' => 'controlServicio("mysql", "start")'],
                                    ['name' => '<i class="fas fa-stop"></i> Detener', 'onclick' => 'controlServicio("mysql", "stop")'],
                                    ['name' => '<i class="fas fa-sync-alt"></i> Reiniciar', 'onclick' => 'controlServicio("mysql", "restart")']
                                ],
                                'body' => '
                <div class="service-stats">
                    <p><i class="fas fa-tasks"></i> <strong>Status:</strong> ' . $servicios['mysql']['status_detail'] . '</p>
                    <p><i class="fas fa-info-circle"></i> <strong>Descripción:</strong> ' . $servicios['mysql']['description'] . '</p>
                    <p><i class="fas fa-clock"></i> <strong>Uptime:</strong> ' . $servicios['mysql']['uptime'] . '</p>
                    <p><i class="fas fa-memory"></i> <strong>RAM:</strong> ' . $servicios['mysql']['memory'] . ' MB</p>
                </div>'
                            ]);
                            ?>
                        </div>

                        <!-- FTP -->
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => '<i class="fas fa-file-upload"></i> FTP <span class="badge badge-' . $servicios['ftp']['color'] . '">' . $servicios['ftp']['status'] . '</span>',
                                'dropdown' => true,
                                'dropdown_header' => 'Acciones',
                                'dropdown_items' => [
                                    ['name' => '<i class="fas fa-power-off"></i> Iniciar', 'onclick' => 'controlServicio("vsftpd", "start")'],
                                    ['name' => '<i class="fas fa-stop"></i> Detener', 'onclick' => 'controlServicio("vsftpd", "stop")'],
                                    ['name' => '<i class="fas fa-sync-alt"></i> Reiniciar', 'onclick' => 'controlServicio("vsftpd", "restart")']
                                ],
                                'body' => '
                <div class="service-stats">
                    <p><i class="fas fa-tasks"></i> <strong>Status:</strong> ' . $servicios['ftp']['status_detail'] . '</p>
                    <p><i class="fas fa-info-circle"></i> <strong>Descripción:</strong> ' . $servicios['ftp']['description'] . '</p>
                    <p><i class="fas fa-clock"></i> <strong>Uptime:</strong> ' . $servicios['ftp']['uptime'] . '</p>
                    <p><i class="fas fa-memory"></i> <strong>RAM:</strong> ' . $servicios['ftp']['memory'] . ' MB</p>
                </div>'
                            ]);
                            ?>
                        </div>
                    </div>

                    <div class="row">
                        <!-- SSH -->
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => '<i class="fas fa-lock"></i> SSH <span class="badge badge-' . $servicios['ssh']['color'] . '">' . $servicios['ssh']['status'] . '</span>',
                                'dropdown' => true,
                                'dropdown_header' => 'Acciones',
                                'dropdown_items' => [
                                    ['name' => '<i class="fas fa-power-off"></i> Iniciar', 'onclick' => 'controlServicio("ssh", "start")'],
                                    ['name' => '<i class="fas fa-stop"></i> Detener', 'onclick' => 'controlServicio("ssh", "stop")'],
                                    ['name' => '<i class="fas fa-sync-alt"></i> Reiniciar', 'onclick' => 'controlServicio("ssh", "restart")']
                                ],
                                'body' => '
                <div class="service-stats">
                    <p><i class="fas fa-tasks"></i> <strong>Status:</strong> ' . $servicios['ssh']['status_detail'] . '</p>
                    <p><i class="fas fa-info-circle"></i> <strong>Descripción:</strong> ' . $servicios['ssh']['description'] . '</p>
                    <p><i class="fas fa-clock"></i> <strong>Uptime:</strong> ' . $servicios['ssh']['uptime'] . '</p>
                    <p><i class="fas fa-memory"></i> <strong>RAM:</strong> ' . $servicios['ssh']['memory'] . ' MB</p>
                </div>'
                            ]);
                            ?>
                        </div>

                        <!-- Cron -->
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => '<i class="fas fa-clock"></i> Cron <span class="badge badge-' . $servicios['cron']['color'] . '">' . $servicios['cron']['status'] . '</span>',
                                'dropdown' => true,
                                'dropdown_header' => 'Acciones',
                                'dropdown_items' => [
                                    ['name' => '<i class="fas fa-power-off"></i> Iniciar', 'onclick' => 'controlServicio("cron", "start")'],
                                    ['name' => '<i class="fas fa-stop"></i> Detener', 'onclick' => 'controlServicio("cron", "stop")'],
                                    ['name' => '<i class="fas fa-sync-alt"></i> Reiniciar', 'onclick' => 'controlServicio("cron", "restart")']
                                ],
                                'body' => '
                <div class="service-stats">
                    <p><i class="fas fa-tasks"></i> <strong>Status:</strong> ' . $servicios['cron']['status_detail'] . '</p>
                    <p><i class="fas fa-info-circle"></i> <strong>Descripción:</strong> ' . $servicios['cron']['description'] . '</p>
                    <p><i class="fas fa-clock"></i> <strong>Uptime:</strong> ' . $servicios['cron']['uptime'] . '</p>
                    <p><i class="fas fa-memory"></i> <strong>RAM:</strong> ' . $servicios['cron']['memory'] . ' MB</p>
                </div>'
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

    <script>
        var BASE_PATH = " <?= BASE_PATH ?>"; 
    </script>
    <script src="<?= BASE_PATH . '/vendor/sweetalert2/sweetalert2.all.min.js' ?>"></script>
    <script src="<?= BASE_PATH . '/js/servicios/servicios.js' ?>"></script>

</body>

</html>