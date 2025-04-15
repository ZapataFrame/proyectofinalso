<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Login</title>
    <?php include(VIEWS_PATH . "/Templates/styles.php"); ?>

</head>

<body class="bg-gradient-primary d-flex justify-content-center align-items-center min-vh-100">

    <div class="container row justify-content-center w-100">

        <!-- Outer Row -->
        <div class="row justify-content-center align-items-center col-xl-5 col-sm-10">
            <div class="w-100 mb-3">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <?php
                        $status = $_GET['status'];
                        $mensaje;
                        switch ($status) {
                            case 'fail':
                                $mensaje = 'Credenciales invalidas';
                                break;
                            case '':
                                $mensaje = 'Credenciales invalidas';
                        }
                        if (isset($status)) { ?>

                            <div class="w-100 bg-secondary text-white text-center py-4"
                                style="height: 80px; font-size: 1.2rem;">
                                <span class="d-block h-100 d-flex align-items-center justify-content-center">
                                    <?= $mensaje ?>
                                </span>
                            </div>

                        <?php } ?>
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Login</h1>
                            </div>
                            <form method="POST" action="" class="user">
                                <div class="form-group">
                                    <input name="username" type="username" class="form-control form-control-user"
                                        id="exampleInputEmail" placeholder="Username..." required>
                                </div>
                                <div class="form-group">
                                    <input name="password" type="password" class="form-control form-control-user"
                                        id="exampleInputPassword" placeholder="Password" required>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox" class="custom-control-input" id="customCheck"
                                            name="remember">
                                        <label class="custom-control-label" for="customCheck">Remember Me</label>
                                    </div>
                                </div>
                                <input type="submit" value="Login" class="btn btn-primary btn-user btn-block">
                            </form>
                            <hr>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>