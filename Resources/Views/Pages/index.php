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

                    page_heading([
                        'title' => "Bienvenido {$username}",
                        'show_button' => true,
                        'button_text' => 'Generate Report',
                        'button_link' => '/reportes/pdf',
                        'button_color' => 'primary',
                        'button_icon' => 'fa-file-pdf'
                    ]);
                    ?>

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