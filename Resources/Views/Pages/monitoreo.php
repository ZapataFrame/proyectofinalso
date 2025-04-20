<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- temporal para autorefrescar,obviamente no es optimo -->
    <!-- <meta http-equiv="refresh" content="5" /> -->

    <title>Zapataframe - Monitoreo</title>
    <?php include(VIEWS_PATH . "/Templates/styles.php"); ?>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <?php include VIEWS_PATH . '/Templates/sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <?php include VIEWS_PATH . '/Templates/topbar.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <?php
                    include VIEWS_PATH . '/Partials/page_heading.php';
                    page_heading([
                        'title' => 'Monitoreo',
                        'show_button' => false
                    ]);
                    ?>


                    <!-- Content Row -->
                    <div class="row">
                        <!-- small_cards -->
                        <?php
                        include VIEWS_PATH . "/Partials/small_card.php";

                        // Disco usado
                        small_card([
                            'title' => 'Disco',
                            'show_progress' => true,
                            'icon' => "fa-hdd",
                            // estos son para cargar el contenido dinamico
                            'id_value' => 'disk_value',
                            'id_color' => 'disk_color',
                            'id_progress' => 'disk_progress',
                        ]);

                        // Memoria usada
                        small_card([
                            'title' => 'Memoria',
                            'show_progress' => true,
                            'icon' => 'fa-memory',
                            // estos son para cargar el contenido dinamico
                            'id_value' => 'memory_value',
                            'id_color' => 'memory_color',
                            'id_progress' => 'memory_progress',
                        ]);

                        //Cpu usage
                        small_card([
                            'title' => 'CPU',
                            'show_progress' => true,
                            'icon' => 'fa-microchip',
                            // estos son para cargar el contenido dinamico
                            'id_value' => 'cpu_value',
                            'id_color' => 'cpu_color',
                            'id_progress' => 'cpu_progress'
                        ]);
                        ?>
                        <!-- boton para detener y reanudar actualizacion -->
                        <div class="col-xl-3 col-lg-3 d-flex align-items-center justify-content-center mb-4">
                            <button id="toggle-refresh" onclick="togleRefresh()" class="btn btn-danger btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="fas fa-pause"></i>
                                </span>
                                <span class="text">Pause monitoring</span>
                            </button>
                        </div>
                    </div>
                    <!-- Content Row -->

                    <?php include VIEWS_PATH . '/Partials/card.php' ?>
                    <!-- Disk used -->
                    <div class="row mb-4">
                        <div class="col-xl-8">
                            <?php
                            card([
                                'header' => "Disk usage <span name='disk_badge' class='badge'>?</span>",
                                'body' => '
                                    <div class="chart-area">
                                        <canvas id="diskChart"></canvas>
                                    </div>'
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-4 ">
                            <?php
                            card([
                                'header' => "Disk Usage <span name='disk_badge' class='badge'>?</span>",
                                'body' => "<div>
                                <p><i class='fas fa-hdd'></i> <strong>Disco usada:</strong> <span id='disk_used'>0</span>GB</p>
                                <p><i class='fas fa-sd-card'></i> <strong>Disco libre:</strong> <span id='disk_free'>0</span>GB</p>
                                <p><i class='fas fa-database'></i> <strong>Disco Total:</strong> <span id='disk_total'>0</span>GB</p>
                                <p><i class='fas fa-tachometer-alt'></i> <strong>Disco consumo:</strong> <span id='disk_usage'>0</span>%</p>
                                </div>"
                            ]);
                            ?>
                        </div>
                    </div>
                    <!-- Memory usage-->
                    <div class="row mb-4">
                        <div class="col-xl-8 col-lg-3">
                            <?php
                            card([
                                'header' => "Memory usage <span name='memory_badge' class='badge'>?</span>",
                                'body' => '
                                    <div class="chart-area">
                                        <canvas id="memoryChart"></canvas>
                                    </div>'
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => "Memory <span name='memory_badge' class='badge'>?</span>",
                                'body' => "<div>
                                <p><i class='fas fa-memory'></i> <strong>Memoria usada:</strong> <span id='memory_used'>0</span>GB</p>
                                <p><i class='fas fa-user-astronaut'></i> <strong>Memoria libre:</strong> <span id='memory_free'>0</span>GB</p>
                                <p><i class='fas fa-bolt'></i> <strong>Memoria cache:</strong> <span id='memory_cached'>0</span>GB</p>
                                <p><i class='fas fa-share-alt'></i> <strong>Memoria compartida:</strong> <span id='memory_shared'>0</span>GB</p>
                                <p><i class='fas fa-sd-card'></i> <strong>Memoria Total:</strong> <span id='memory_total'>0</span>GB</p>
                                <p><i class='fas fa-tachometer-alt'></i> <strong>Memoria consumo:</strong> <span id='memory_usage'>0</span>%</p>
                                </div>"
                            ]);
                            ?>
                        </div>
                    </div>
                    <!-- CPU usage -->
                    <div class="row mb-4">
                        <div class="col-xl-8 col-lg-3">
                            <?php
                            card([
                                'header' => "CPU usage <span name='cpu_badge' class='badge'>?</span>",
                                'body' => '
                                    <div class="chart-area">
                                        <canvas id="cpuChart"></canvas>
                                    </div>'
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => "Cpu <span name='cpu_badge' class='badge'>?</span>",
                                'body' => "<div>
                                <p><i class='fas fa-microchip'></i> <strong>CPU consumo:</strong> <span id='cpu_usage'>0</span>%</p>
                                <p><i class='fas fa-project-diagram'></i> <strong>CPU cores:</strong> <span id='cpu_cores'>0</span></p>
                                </div>"
                            ]);
                            ?>
                        </div>
                    </div>
                </div>
                <!-- End of Main Content -->

                <?php include VIEWS_PATH . '/Templates/footer.php'; ?>
            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <?php
        include VIEWS_PATH . '/Templates/scroll-to-top.php';
        include VIEWS_PATH . '/Templates/logout-modal.php';
        include VIEWS_PATH . '/Templates/scripts.php';
        ?>

        <script>
            var BASE_PATH = "<?= BASE_PATH ?>";
        </script>

        <script src="<?= BASE_PATH . '/js/charts/models/MetricsChart.js' ?>"></script>
        <script src="<?= BASE_PATH . '/js/charts/monitoring.js' ?>"></script>

</body>

</html>