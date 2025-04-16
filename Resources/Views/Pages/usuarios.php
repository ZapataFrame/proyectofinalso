<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Zapataframe - Usuarios</title>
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
                    page_heading([
                        'title' => 'Usuarios',
                        'show_button' => false
                    ]);
                    ?>

                    <?php include VIEWS_PATH . '/Partials/card.php'; ?>
                    <div class="row mb-4">
                        <div class="col-xl-4">
                            <?php
                            card([
                                'header' => "Crear usuario",
                                'body' => '<form class="user" onsubmit="register(event)">
                                    <div class="form-group">
                                        <input id="username_input" type="text" class="form-control form-control-user" 
                                            placeholder="Username" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <input id="password_input" type="password" class="form-control form-control-user" 
                                            placeholder="Password" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <input id="confirm_input" type="password" class="form-control form-control-user" 
                                            placeholder="Repeat Password" autocomplete="off">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        Register Account
                                    </button>
                                </form>'
                            ]);
                            ?>
                        </div>
                        <div class="col-xl-8 col-lg-2">
                            <?php
                            // . . . quiten esto profa 
                            card([
                                'header' => "Usuarios",
                                'body' => '<div class="table-responsive" style="max-height: 300px; overflow: auto;">
                                    <table class="table table-bordered table-hover mb-0" id="dataTable" width="100%" cellspacing="0"">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-nowrap text-center">ID</th>
                                                <th class="text-nowrap text-center">Username</th>
                                                <th class="text-nowrap text-center">Admin</th>
                                                <th class="text-nowrap text-center">Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody>'
                                    . implode('', array_map(function ($user) {
                                        $isCurrentUser = ($_SESSION['user']['id'] == $user['id']);
                                        $adminIcon = $user['admin'] ? 'fa-user-tie text-success' : 'fa-user-tie';
                                        
                                        return '
                                            <tr>
                                                <td class="text-center">' . $user['id'] . '</td>
                                                <td>' . $user['usuario'] . '</td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="form-check-input" 
                                                        onChange="' . (!$isCurrentUser ? 'updatePrivileges(' . $user['id'] . ')' : '') . '"  
                                                        id="check_' . $user['id'] . '" 
                                                        ' . ($user['admin'] ? 'checked' : '') . '
                                                        ' . ($isCurrentUser ? 'disabled' : '') . '>
                                                    <label class="form-check-label ms-2" for="check_' . $user['id'] . '">
                                                        <i class="fas ' . $adminIcon . '"></i>
                                                    </label>
                                                </td>
                                                <td class="text-center">
                                                    <button onClick="' . (!$isCurrentUser ? 'deleteUser(' . $user['id'] . ')' : '') . '" 
                                                            class="btn btn-sm btn-outline-danger delete-user" 
                                                            data-id="' . $user['id'] . '" 
                                                            ' . ($isCurrentUser ? 'disabled' : '') . '>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>';
                                    }, $UseriosData)) .
                                    '</tbody>
                                    </table>
                                </div>'
                            ]);
                            ?>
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
    <script src="<?= BASE_PATH . '/vendor/sweetalert2/sweetalert2.all.min.js' ?>"></script>
    <script src="<?= BASE_PATH . '/js/usuarios/usuarios.js' ?>"></script>
</body>

</html>