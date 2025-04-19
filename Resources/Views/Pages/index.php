<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Home</title>
    <?php include(VIEWS_PATH . "/Templates/styles.php"); ?>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php
        include_once(VIEWS_PATH . "/Templates/sidebar.php"); ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <?php include_once(VIEWS_PATH . "/Templates/topbar.php"); ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <?php
                    include_once(VIEWS_PATH . "/Partials/page_heading.php");
                    include VIEWS_PATH . '/Partials/card.php';
                    page_heading([
                        'title' => "Bienvenido {$username}"
                    ]);
                    ?>

                    <div class="row">
                        <!-- terminal -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <?php
                            card([
                                'header' => '<i class="fas fa-terminal text-primary"></i> Terminal',
                                'body' => '
                                            <div class="service-description">
                                                <p class="mb-3"><i class="fas fa-code"></i> <strong>Ejecuta comandos</strong> como en una terminal Linux real 100%</p>
                                                <p class="mb-4">Acceso completo a la línea de comandos del servidor, todo listo para el sudo rm.</p>
                                                <button 
                                                    onclick="window.location.href=\'' . BASE_PATH . '/terminal\'" 
                                                    class="btn btn-primary btn-block">
                                                    <i class="fas fa-play mr-2"></i> Abrir Terminal
                                                </button>
                                            </div>
                                        '
                            ]);
                            ?>
                        </div>

                        <!-- monitoreo -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <?php
                            card([
                                'header' => '<i class="fas fa-heartbeat text-danger"></i> Monitoreo',
                                'body' => '
                                            <div class="service-description">
                                                <p class="mb-3"><i class="fas fa-chart-line"></i> <strong>Estado del servidor</strong> en tiempo real</p>
                                                <p class="mb-4">Visualiza CPU, RAM, disco, todo con graficas para que este bien bonito. ¡Que no se queme el server!</p>
                                                <button 
                                                    onclick="window.location.href=\'' . BASE_PATH . '/monitoreo\'" 
                                                    class="btn btn-danger btn-block">
                                                    <i class="fas fa-tachometer-alt mr-2"></i> Ver Dashboard
                                                </button>
                                            </div>
                                        '
                            ]);
                            ?>
                        </div>

                        <!-- servicios -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <?php
                            card([
                                'header' => '<i class="fas fa-cogs text-warning"></i> Servicios',
                                'body' => '
                                            <div class="service-description">
                                                <p class="mb-3"><i class="fas fa-power-off"></i> <strong>Controla los servicios</strong> Solo con un click, ¡¡Nunca habia sido tan fácil!!</p>
                                                <p class="mb-4">Inicia, detén o reinicia servicios control total de tu servidor.</p>
                                                <button 
                                                    onclick="window.location.href=\'' . BASE_PATH . '/servicios\'" 
                                                    class="btn btn-warning btn-block">
                                                    <i class="fas fa-sliders-h mr-2"></i> Administrar
                                                </button>
                                            </div>
                                        '
                            ]);
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <!-- Soporte -->
                        <div class="col-xl-6 col-md-6 mb-4">
                            <?php
                            card([
                                'header' => '<i class="fas fa-headset text-info"></i> Soporte FREE',
                                'body' => '
                                        <div class="service-description">
                                            <p class="mb-3"><i class="fas fa-clock"></i> <strong>24/7</strong> para TODOS!!!</p>
                                            <p class="mb-4">¿Alguna duda? Nuestro mejor ingeniero esta listo para responderlas todas.</p>
                                            <button 
                                                onclick="window.location.href=\'' . BASE_PATH . '/soporte\'" 
                                                class="btn btn-info btn-block">
                                                <i class="fas fa-life-ring mr-2"></i> Contactar Soporte
                                            </button>
                                        </div>
                                    '
                            ]);
                            ?>
                        </div>

                        <!-- manuales -->
                        <div class="col-xl-6 col-md-6 mb-4">
                            <?php
                            card([
                                'header' => '<i class="fas fa-book text-success"></i> Manuales',
                                'body' => '
                                        <div class="service-description">
                                            <p class="mb-3"><i class="fas fa-graduation-cap"></i> <strong>La mejor guía</strong> de noob a pro</p>
                                            <p class="mb-4">Si no tienes los conocimientos de como funciona esta aplicacion echale un vistazo.</p>
                                            <button 
                                                onclick="window.location.href=\'' . BASE_PATH . '/manuales\'" 
                                                class="btn btn-success btn-block">
                                                <i class="fas fa-download mr-2"></i> Ver Documentación
                                            </button>
                                        </div>
                                    '
                            ]);
                            ?>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php //include("../Resources/Views/Templates/footer.php"); ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php
    include_once(VIEWS_PATH . "/Templates/scroll-to-top.php");
    include_once(VIEWS_PATH . "/Templates/logout-modal.php");
    include_once(VIEWS_PATH . "/Templates/scripts.php");

    ?>

</body>

</html>