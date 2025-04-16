<!-- Sidebar -->

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= BASE_PATH . '/home' ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-gamepad"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Zapataframe</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Terminal -->
    <li class="nav-item">
        <a class="nav-link" href="<?= BASE_PATH . '/terminal' ?>">
            <i class="fas fa-fw fa-terminal"></i>
            <span>Terminal</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Administracion
    </div>

    <?php if ($_SESSION['user']['admin'] == 1) { ?>
        <!-- Nav Item - Pages Collapse Menu -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
                aria-controls="collapseTwo">
                <i class="fas fa-fw fa-cog"></i>
                <span>Gestión</span>
            </a>
            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Gestionar:</h6>
                    <a class="collapse-item" href="<?= BASE_PATH . '/usuarios' ?>">Usuarios</a>
                    <a class="collapse-item" href="<?= BASE_PATH . '/servicios' ?>">Servicios</a>
                </div>
            </div>
        </li>
    <?php } ?>

    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Dashboard:</h6>
                <a class="collapse-item" href="<?= BASE_PATH . '/monitoreo' ?>">Monitoreo</a>
                <?php if ($_SESSION['user']['admin'] == 1) { ?>
                    <a class="collapse-item" href="<?= BASE_PATH . '/view-logs' ?>">Logs</a>
                <?php } ?>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Documentacion
    </div>

    <!-- Nav Item - Documentacion -->
    <li class="nav-item">
        <a class="nav-link" href="<?= BASE_PATH . '/manuales' ?>">
            <i class="fas fa-fw fa-book"></i>
            <span>Manuales</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">


    <!-- Heading -->
    <div class="sidebar-heading">
        Soporte
    </div>

    <!-- Nav Item - Soporte -->
    <li class="nav-item">
        <a class="nav-link" href="<?= BASE_PATH . '/soporte' ?>">
            <i class="fas fa-fw fa-headset"></i>
            <span>Soporte</span></a>
    </li>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->