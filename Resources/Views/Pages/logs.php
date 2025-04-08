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
                    ]); ?>

                    <!--Tabla de los datos obtenidos dele controller  -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Logs recientes</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <div id="dataTable_wrapper" class="dataTables_wrapper dt-bootstrap4">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="dataTables_length" id="dataTable_length"><label>Show <select
                                                        name="dataTable_length" aria-controls="dataTable"
                                                        class="custom-select custom-select-sm form-control form-control-sm">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                    </select> entries</label></div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div id="dataTable_filter" class="dataTables_filter"><label>Search:<input
                                                        type="search" class="form-control form-control-sm"
                                                        placeholder="" aria-controls="dataTable"></label></div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>DATE</th>
                                                    <th>TYPE</th>
                                                    <th>ACTION</th>
                                                    <th>MESSAGE</th>
                                                    <th>USERNAME</th>
                                                    <th>IP</th>
                                                    <th>CONTEXT</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                foreach ($LogsData as $log) {
                                                    echo "<tr>";
                                                    echo "<td>" . ($log['id'] ?? '-') . "</td>";
                                                    echo "<td>" . ($log['date'] ?? '-') . "</td>";
                                                    echo "<td>" . ($log['type'] ?? '-') . "</td>";
                                                    echo "<td>" . ($log['action'] ?? '-') . "</td>";
                                                    echo "<td>" . ($log['message'] ?? '-') . "</td>";
                                                    echo "<td>" . ($log['username'] ?? '-') . "</td>";
                                                    echo "<td>" . ($log['ip'] ?? '-') . "</td>";
                                                    echo "<td class=''>" . ($log['context'] ?? '-') . "</td>";
                                                    echo "</tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>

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
    <script src="cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
</body>

</html>