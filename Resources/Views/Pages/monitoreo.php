<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Monitoreo</title>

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

                        // obviamente esto lo voy a quitar de aqui
                        $disk_used = trim(shell_exec('df -h / | awk \'NR==2 {print $5}\' | sed \'s/%//\''));
                        $mem_used = trim(shell_exec('free -m | awk \'/Mem:/ {printf "%.0f", $3/$2 * 100}\''));
                        $cpu_used = trim(shell_exec('top -bn1 | grep "Cpu(s)" | awk \'{print 100 - $8}\''));
                        $cpu_temp = trim(shell_exec('cat /sys/class/thermal/thermal_zone*/temp | awk \'{print $1/1000}\''));

                        // Disco usado
                        small_card([
                            'title' => 'Disco Usado',
                            'value' => "$disk_used%",
                            'show_progress' => true,
                            'progress_value' => $disk_used,
                            'color' => 'info',
                            'icon' => "fa-memory"
                        ]);

                        // Memoria usada
                        small_card([
                            'title' => 'Memoria',
                            'value' => "$mem_used%",
                            'show_progress' => true,
                            'progress_value' => $mem_used,
                            'color' => 'warning',
                            'icon' => 'fa-memory'
                        ]);

                        //Cpu usage
                        small_card([
                            'title' => 'CPU Usage',
                            'value' => "$cpu_used%",
                            'show_progress' => true,
                            'progress_value' => $cpu_used,
                            'color' => 'danger',
                            'icon' => 'fa-microchip'
                        ]);

                        // Temperature
                        small_card([
                            'title' => 'Temperatura',
                            'value' => "$cpu_temp°C",
                            'show_progress' => true,
                            'progress_value' => $cpu_temp,
                            'color' => 'success',
                            'icon' => 'fa-temperature-high'
                        ]);
                        ?>

                    </div>
                    <!-- Content Row -->

                    <?php include VIEWS_PATH . '/Partials/card.php' ?>
                    <!-- Disk used -->
                    <div class="row">
                        <div class="col-xl-8 col-lg-7">
                            <?php
                            card([
                                'header' => 'Disk used <span class="badge badge-success">Well</span>',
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
                        <div class="col-xl-4 col-lg-7">
                            <?php
                            card([
                                'header' => 'Disk Usage <span class="badge badge-success">Well</span>',
                                'body' => 'Some stuff there like button {days weeks months}. .. '
                            ]);
                            ?>
                        </div>
                    </div>
                    <!-- Memory -->
                    <div class="row">
                        <div class="col-xl-8 col-lg-7">
                            <?php
                            card([
                                'header' => 'Memory <span class="badge badge-success">Well</span>',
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
                        <div class="col-xl-4 col-lg-7">
                            <?php
                            card([
                                'header' => 'Memory <span class="badge badge-success">Well</span>',
                                'body' => 'Some stuff there like button {days weeks months}. .. '
                            ]);
                            ?>
                        </div>
                    </div>
                    <!-- CPU usage -->
                    <div class="row">
                        <div class="col-xl-8 col-lg-7">
                            <?php
                            card([
                                'header' => 'CPU usage <span class="badge badge-danger">Bad</span>',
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
                        <div class="col-xl-4 col-lg-7">
                            <?php
                            card([
                                'header' => 'CPU usage <span class="badge badge-danger">Bad</span>',
                                'body' => 'Some stuff there like button {days weeks months}. .. '
                            ]);
                            ?>
                        </div>
                    </div>
                    <!-- Temp -->
                    <div class="row">
                        <div class="col-xl-8 col-lg-7">
                            <?php
                            card([
                                'header' => 'Temp <span class="badge badge-warning">meh</span>',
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
                        <div class="col-xl-4 col-lg-7">
                            <?php
                            card([
                                'header' => 'Temp <span class="badge badge-warning">Meh</span>',
                                'body' => 'Some stuff there like button {days weeks months}. .. '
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