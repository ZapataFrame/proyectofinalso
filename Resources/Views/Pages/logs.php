<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Logs</title>
    <?php include(VIEWS_PATH . "/Templates/styles.php"); ?>
    <link rel="stylesheet" href="cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">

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

                    <?php include VIEWS_PATH . '/Partials/page_heading.php';
                    page_heading([
                        'title' => 'Logs',
                        'show_button' => true,
                        'button_text' => 'Upload to repo',
                        'button_link' => '#upload-repo',
                        'button_color' => 'danger',
                        'button_icon' => 'fa-upload',
                        'button_onclick' => 'uploadToRepo()'
                    ]); ?>
                    <div class="row">
                        <!-- Tabla de logs -->
                        <div class="card shadow mb-4 col-xl-9">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h5 class="m-2 font-weight-bold text-primary">Logs recientes</h5>
                                <div class="d-flex">
                                    <div class="dataTables_length mr-3">
                                        <label class="m-0">Tipo:
                                            <select id="type-select" class="custom-select custom-select-sm">
                                                <option value="ALL">Todos</option>
                                                <option value="AUTH">Autentificacion</option>
                                                <option value="SHELL">Consola</option>
                                                <option value="SERVICE">Servicios</option>
                                                <option value="INFO">Informacion</option>
                                                <option value="ERROR">Errores</option>
                                            </select>
                                        </label>
                                        <label class="m-0">Ultimos:
                                            <select id="lastest-select" class="custom-select custom-select-sm">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select>
                                        </label>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                        <button id="toggle-filter" onclick="filterLogs()"
                                            class="btn btn-primary btn-icon-split">
                                            <span class="icon text-white-50">
                                                <i class="fas fa-filter"></i>
                                            </span>
                                            <span class="text">Filtrar</span>
                                        </button>
                                    </div>
                                    <!-- quisiera agregar esto pero seria un extra . . . -->
                                    <!-- <div class="dataTables_filter">
                                        <label class="m-0">Buscar:
                                            <input type="search" class="form-control form-control-sm ml-2"
                                                placeholder="">
                                        </label>
                                    </div> -->
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover mb-0" id="dataTable" width="100%"
                                        cellspacing="0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-nowrap">ID</th>
                                                <th class="text-nowrap">Fecha</th>
                                                <th>Tipo</th>
                                                <th>Acción</th>
                                                <th>Mensaje</th>
                                                <th>Usuario</th>
                                                <th>IP</th>
                                                <th>Contexto</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($LogsData as $log): ?>
                                                <tr>
                                                    <td class="text-center"><?= $log['id'] ?></td>
                                                    <td class="text-nowrap"><?= $log['date'] ?>
                                                    </td>
                                                    <td><span class="badge badge-<?php
                                                    switch ($log['type']) {
                                                        case 'ERROR':
                                                            echo 'danger';
                                                            break;
                                                        case 'SHELL':
                                                            echo 'info';
                                                            break;
                                                        case 'AUTH':
                                                            echo 'secondary';
                                                            break;
                                                        case 'SERVICE':
                                                            echo 'warning';
                                                            break;
                                                        default:
                                                            echo 'primary';
                                                            break;
                                                    }
                                                    ?>"><?= $log['type'] ?></span></td>
                                                    <td><?= $log['action'] ?></td>
                                                    <td class="text-truncate" style="max-width: 200px;"
                                                        title="<?= $log['message'] ?>">
                                                        <?= $log['message'] ?>
                                                    </td>
                                                    <td><?= $log['username'] ?></td>
                                                    <td class="text-nowrap"><?= $log['ip'] ?></td>
                                                    <td class="small text-muted">
                                                        <div
                                                            style="scrollbar-width:tiny; max-height: 80px; overflow-y: auto;">
                                                            <?php
                                                            $context = json_decode($log['context'], true);
                                                            if ($context) {
                                                                foreach ($context as $key => $value) {
                                                                    echo '<div><strong>' . $key . ':</strong> ' . $value . '</div>';
                                                                }
                                                            } else {
                                                                echo htmlspecialchars($log['context']);
                                                            }
                                                            ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Archivos de los logs -->
                        <div class="col-xl-3 pl-xl-3">
                            <div class="card shadow mb-4 h-100">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Archivos de logs</h6>
                                </div>
                                <div class="card-body p-2" style="">
                                    <?php foreach ($archivos as $archivo): ?>
                                        <!-- de momento esperar a ver si quiero descargarlo mostrarlo o q -->
                                        <a href="<?= "#download" ?>" target=""
                                            class="btn btn-secondary btn-icon-split btn-sm border mb-2 w-100">
                                            <span class="icon text-white-50">
                                                <i class="fas fa-file-alt"></i>
                                            </span>
                                            <span class="text w-100">
                                                <?= basename($archivo) ?>
                                            </span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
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

    <script>
        var BASE_PATH = " <?= BASE_PATH ?>"; 
    </script>
    <script src="<?= BASE_PATH . '/vendor/sweetalert2/sweetalert2.all.min.js' ?>"></script>
    <script src="<?= BASE_PATH . '/js/logs/logs.js' ?>"></script>
</body>

</html>