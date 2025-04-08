<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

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
                            'value' => $metricas['disk']['usage'] . "%",
                            'show_progress' => true,
                            'progress_value' => $metricas['disk']['usage'],
                            'color' => $metricas['disk']['color'],
                            'icon' => "fa-memory"
                        ]);

                        // Memoria usada
                        small_card([
                            'title' => 'Memoria',
                            'value' => $metricas['memory']['usage'] . "%",
                            'show_progress' => true,
                            'progress_value' => $metricas['memory']['usage'],
                            'color' => $metricas['memory']['color'],
                            'icon' => 'fa-memory'
                        ]);

                        //Cpu usage
                        small_card([
                            'title' => 'CPU',
                            'value' => $metricas['cpu']['usage'] . "%",
                            'show_progress' => true,
                            'progress_value' => $metricas['cpu']['usage'],
                            'color' => $metricas['cpu']['color'],
                            'icon' => 'fa-microchip'
                        ]);
                        ?>

                    </div>
                    <!-- Content Row -->

                    <?php include VIEWS_PATH . '/Partials/card.php' ?>
                    <!-- Disk used -->
                    <div class="row mb-4">
                        <div class="col-xl-8">
                            <?php
                            card([
                                'header' => "Disk usage <span class='badge badge-{$metricas['disk']['color']}'>{$metricas['disk']['status']}</span>",
                                'dropdown' => true,
                                'dropdown_items' => [
                                    ['href' => "#", 'name' => '<i class="fas fa-terminal"></i> Consola SQL'],
                                    ['href' => "#", 'name' => '<i class="fas fa-database"></i> Respaldar']
                                ],
                                'body' => '
                                    <div class="chart-area">
                                        <canvas id="myAreaChart"></canvas>
                                    </div>'
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-4 ">
                            <?php
                            card([
                                'header' => "Disk Usage <span class='badge badge-{$metricas['disk']['color']}'>{$metricas['disk']['status']}</span>",
                                'body' => "<div>
                                    <p><i class='fas fa-hdd'></i> <strong>Disco usada:</strong> {$metricas['disk']['used']}GB</p>
                                    <p><i class='fas fa-sd-card'></i> <strong>Disco libre:</strong> {$metricas['disk']['free']}GB</p>
                                    <p><i class='fas fa-database'></i> <strong>Disco Total:</strong> {$metricas['disk']['total']}GB</p>
                                    <p><i class='fas fa-tachometer-alt'></i> <strong>Disco consumo:</strong> {$metricas['disk']['usage']}%</p>
                                </div>"
                            ]);
                            ?>
                        </div>
                    </div>
                    <!-- Memory -->
                    <div class="row mb-4">
                        <div class="col-xl-8 col-lg-3">
                            <?php
                            card([
                                'header' => "Memory <span class='badge badge-{$metricas['memory']['color']}'>{$metricas['memory']['status']}</span>",
                                'dropdown' => true,
                                'dropdown_items' => [
                                    ['href' => "#query", 'name' => '<i class="fas fa-terminal"></i> Consola SQL'],
                                    ['href' => "#backup", 'name' => '<i class="fas fa-database"></i> Respaldar']
                                ],
                                'body' => '
                                    <div class="chart-area">
                                        <canvas id="myAreaChart"></canvas>
                                    </div>'
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => "Memory <span class='badge badge-{$metricas['memory']['color']}'>{$metricas['memory']['status']}</span>",
                                'body' => "<div>
                                    <p><i class='fas fa-memory'></i> <strong>Memoria usada:</strong> {$metricas['memory']['used']}GB</p>
                                    <p><i class='fas fa-user-astronaut'></i> <strong>Memoria libre:</strong> {$metricas['memory']['free']}GB</p>
                                    <p><i class='fas fa-bolt'></i> <strong>Memoria cache:</strong> {$metricas['memory']['cached']}GB</p>
                                    <p><i class='fas fa-share-alt'></i> <strong>Memoria compartida:</strong> {$metricas['memory']['shared']}GB</p>
                                    <p><i class='fas fa-sd-card'></i> <strong>Memoria Total:</strong> {$metricas['memory']['total']}GB</p>
                                    <p><i class='fas fa-tachometer-alt'></i> <strong>Memoria consumo:</strong> {$metricas['cpu']['usage']}%</p>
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
                                'header' => "CPU usage <span class='badge badge-{$metricas['cpu']['color']}'>{$metricas['cpu']['status']}</span>",
                                'dropdown' => true,
                                'dropdown_items' => [
                                    ['href' => "#query", 'name' => '<i class="fas fa-terminal"></i> Consola SQL'],
                                    ['href' => "#backup", 'name' => '<i class="fas fa-database"></i> Respaldar']
                                ],
                                'body' => '
                                    <div class="chart-area">
                                        <canvas id="myAreaChart"></canvas>
                                    </div>'
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-4 col-lg-3">
                            <?php
                            card([
                                'header' => "CPU usage <span class='badge badge-{$metricas['cpu']['color']}'>{$metricas['cpu']['status']}</span>",
                                'body' => "<div>
                                    <p><i class='fas fa-microchip'></i> <strong>CPU consumo:</strong> {$metricas['cpu']['usage']}%</p>
                                    <p><i class='fas fa-project-diagram'></i> <strong>CPU cores:</strong> {$metricas['cpu']['cores']}</p>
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

</body>

</html>