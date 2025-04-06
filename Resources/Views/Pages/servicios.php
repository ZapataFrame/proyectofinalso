<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Servicios</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="../assets/img/undraw_rocket.svg" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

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
                        'subtitle' => 'Monitor y control de servicios críticos',
                        'show_button' => true,
                        'button_text' => 'Nuevo Servicio',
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

                    <!-- Servicios Esenciales -->
                    <div class="row">
                        <?php
                        include VIEWS_PATH . '/Partials/card.php';
                        ?>
                        <!-- Servicio 1: PhpMyAdmin (Mejorado) -->
                        <div class="col-lg-6 mb-4">
                            <?php
                            card([
                                'header' => 'PhpMyAdmin <span class="badge badge-success">Activo</span>',
                                'dropdown' => true,
                                'dropdown_header' => 'Administrar',
                                'dropdown_items' => [
                                    ['href' => "#start", 'name' => '<i class="fas fa-play text-success"></i> Iniciar'],
                                    ['href' => "#restart", 'name' => '<i class="fas fa-redo text-primary"></i> Reiniciar'],
                                    ['href' => "#stop", 'name' => '<i class="fas fa-stop text-danger"></i> Detener'],
                                    ['href' => "#logs", 'name' => '<i class="fas fa-file-alt"></i> Ver logs']
                                ],
                                'body' => function () {
                                    echo '<div class="service-details">
                                <p><i class="fas fa-info-circle"></i> <strong>Versión:</strong> 5.2.1</p>
                                <p><i class="fas fa-clock"></i> <strong>Uptime:</strong> 7d 12h</p>
                                <p><i class="fas fa-link"></i> <strong>URL:</strong> <a href="http://localhost/phpmyadmin" target="_blank">/phpmyadmin</a></p>
                              </div>
                              <div class="mt-3">
                                <canvas id="phpmyadminChart" height="80"></canvas>
                              </div>';
                                }
                            ]);
                            ?>
                        </div>

                        <!-- Servicio 2: MySQL Database -->
                        <div class="col-lg-6 mb-4">
                            <?php
                            card([
                                'header' => 'MySQL Server <span class="badge badge-success">Activo</span>',
                                'dropdown' => true,
                                'dropdown_items' => [
                                    ['href' => "#query", 'name' => '<i class="fas fa-terminal"></i> Consola SQL'],
                                    ['href' => "#backup", 'name' => '<i class="fas fa-database"></i> Respaldar']
                                ],
                                'body' => '<div class="service-metrics">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="metric-box">
                                            <h6>Conexiones</h6>
                                            <h4 class="text-primary">42</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="metric-box">
                                            <h6>Consultas/s</h6>
                                            <h4 class="text-info">128</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="alert alert-warning mt-3">
                                    <i class="fas fa-exclamation-circle"></i> <strong>Alerta:</strong> 3 consultas lentas
                                </div>
                             </div>'
                            ]);
                            ?>
                        </div>

                        <!-- Servicio 3: Apache Web Server -->
                        <div class="col-lg-6 mb-4">
                            <?php
                            card([
                                'header' => 'Apache HTTPD <span class="badge badge-warning">Inestable</span>',
                                'color' => 'warning',
                                'body' => function () {
                                    echo '<div class="service-status">
                                <div class="progress mb-3">
                                    <div class="progress-bar bg-warning" style="width: 85%">85% RAM</div>
                                </div>
                                <p><i class="fas fa-history"></i> <strong>Último error:</strong> AH00048: child process 1234 did not exit</p>
                                <button class="btn btn-sm btn-outline-warning">Ver detalles</button>
                              </div>';
                                }
                            ]);
                            ?>
                        </div>

                        <!-- Servicio 4: Node.js Microservice -->
                        <div class="col-lg-6 mb-4">
                            <?php
                            card([
                                'header' => 'API Gateway <span class="badge badge-danger">Caído</span>',
                                'color' => 'danger',
                                'body' => '<div class="text-center py-4">
                                <i class="fas fa-power-off fa-3x text-danger mb-3"></i>
                                <h5>Servicio no respondiendo</h5>
                                <button class="btn btn-danger mt-2">
                                    <i class="fas fa-bolt"></i> Reiniciar servicio
                                </button>
                              </div>'
                            ]);
                            ?>
                        </div>
                    </div>

                    <!-- Sección de Servicios Adicionales -->
                    <div class="row">
                        <div class="col-12">
                            <?php
                            card([
                                'header' => '<i class="fas fa-plus-circle"></i> Otros Servicios',
                                'collapsible' => true,
                                'body' => function () {
                                    echo '<div class="row">
                                <div class="col-md-3">
                                    <div class="service-icon-box text-center">
                                        <i class="fas fa-envelope fa-2x text-info"></i>
                                        <h6>Postfix Mail</h6>
                                        <span class="badge badge-success">Online</span>
                                    </div>
                                </div>
                                <!-- Repetir para otros servicios -->
                              </div>';
                                }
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