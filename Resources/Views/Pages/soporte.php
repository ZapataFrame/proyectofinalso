<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Soporte</title>
    <?php include(VIEWS_PATH . "/Templates/styles.php"); ?>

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

                    <?php
                    include VIEWS_PATH . '/Partials/page_heading.php';
                    include VIEWS_PATH . '/Partials/card.php';
                    page_heading([
                        'title' => 'Soporte',
                        'show_button' => false
                    ]);
                    ?>
                    <div class="row">
                        <!-- Email -->
                        <div class="col-xl-6 col-md-6 mb-4">
                            <?php
                            card([
                                'header' => '<i class="fas fa-envelope text-danger"></i> Soporte por Email',
                                'body' => '
                                        <div class="service-description">
                                            <p class="mb-3"><i class="fas fa-clock text-danger"></i> <strong>Respuesta en menos de 24h</strong></p>
                                            <p class="mb-4">Utiliza este medio para consultas tecnicas o que requieran de multiples mensajes, o adjuntar archivos</p>
                                            <button 
                                                onclick="window.open(\'https://mail.google.com/mail/u/0/#inbox\', \'_blank\')"  
                                                class="btn btn-danger btn-block">
                                                <i class="fas fa-paper-plane mr-2"></i> Contactar por Email
                                            </button>
                                        </div>
                                    '
                            ]);
                            ?>
                        </div>

                        <!--WhatsApp -->
                        <div class="col-xl-6 col-md-6 mb-4">
                            <?php
                            card([
                                'header' => '<i class="fab fa-whatsapp text-success"></i> Soporte por WhatsApp',
                                'body' => '
                                        <div class="service-description">
                                            <p class="mb-3"><i class="fas fa-bolt text-success"></i> <strong>Soporte flash</strong></p>
                                            <p class="mb-4">Utiliza este medio solo para urgencias, si requieres una respuesta rapida y breve aqui acude.</p>
                                            <button 
                                                onclick="window.open(\'https://wa.me/528341555555\', \'_blank\')"  
                                                class="btn btn-success btn-block">
                                                <i class="fab fa-whatsapp mr-2"></i> Chatear por WhatsApp
                                            </button>
                                        </div>
                                    '
                            ]);
                            ?>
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

</body>

</html>