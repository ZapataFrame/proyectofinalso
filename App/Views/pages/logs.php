<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Logs</title>

    <!-- Custom fonts for this template-->
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="../assets/img/undraw_rocket.svg" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <?php include("../templates/sidebar.php"); ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <?php include("../templates/topbar.php"); ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <?php
                    include '../partials/page_heading.php';
                    page_heading([
                        'title' => 'Logs',
                        'show_button' => true,
                        'button_text'=>'Upload to repo',
                        'button_link'=>'#upload-repo',
                        'button_color'=>'danger',
                        'button_icon'=>'fa-upload',
                    ]);
                    ?>


                </div>
                <!-- End of Main Content -->

                <?php include("../templates/footer.php"); ?>
            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <?php
        include("../templates/scroll-to-top.php");
        include("../templates/logout-modal.php");
        include("../templates/scripts.php");
        ?>

</body>

</html>