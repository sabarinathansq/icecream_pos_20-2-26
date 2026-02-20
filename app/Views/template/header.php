<!doctype html>
<html lang="en">

<?php
$session = session();
$USER_NAME = $session->get('login')['name'];
$USER_ID = $session->get('login')['id'];
$USER_ROLE = $session->get('login')['role'];
$USER_ADMIN = $session->get('login')['admin'];
?>

<head>


    <meta charset="utf-8" />
    <title>POS | <?= $title ?? 'Dashboard' ?></title>
    <link rel="shortcut icon" href="<?= base_url('/public/logo.png') ?>" type="image/x-icon">


    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesdesign" name="prathap" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <!-- App favicon -->
    <!-- jquery.vectormap css -->
    <link href="<?= base_url() ?>/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css"
        rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?= base_url() ?>/assets/libs/morris.js/morris.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/daterangepicker.css">
    <!-- DataTables -->
    <link href="<?= base_url() ?>/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <link href="<?= base_url() ?>/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css"
        rel="stylesheet" type="text/css" />
    <link href="<?= base_url() ?>/assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="<?= base_url() ?>/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css"
        rel="stylesheet" type="text/css" />
    <!-- Bootstrap Css -->
    <link href="<?= base_url() ?>/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?= base_url() ?>/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= base_url() ?>/assets/css/style.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url() ?>/assets/css/formValidation.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url() ?>/assets/libs/toastr/build/toastr.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url() ?>/assets/css/jquery-confirm.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url() ?>/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url() ?>/assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
    <!-- JAVASCRIPT -->
    <script src="<?= base_url() ?>/assets/libs/jquery/jquery.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/node-waves/waves.min.js"></script>
    <script src="<?= base_url() ?>/assets/js/formValidation.min.js"></script>
    <script src="<?= base_url() ?>/assets/js/bootstrap.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/toastr/build/toastr.min.js"></script>
    <!-- Required datatable js -->
    <script src="<?= base_url() ?>/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <!-- Buttons examples -->
    <script src="<?= base_url() ?>/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/jszip/jszip.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/pdfmake/build/pdfmake.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/pdfmake/build/vfs_fonts.js"></script>
    <script src="<?= base_url() ?>/assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/datatables.net-select/js/dataTables.select.min.js"></script>
    <!-- Responsive examples -->
    <script src="<?= base_url() ?>/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
    <script src="<?= base_url() ?>/assets/js/jquery-confirm.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/select2/js/select2.min.js"></script>
    <!-- Daterange picker -->
    <script src="<?= base_url() ?>/assets/js/moment.min.js"></script>
    <script src="<?= base_url() ?>/assets/js/daterangepicker.min.js"></script>
    <script src="<?= base_url() ?>/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/bootstrap-select.min.css">
    <script src="<?= base_url() ?>/assets/js/bootstrap-select.min.js"></script>

    <link href="<?= base_url() ?>assets/css/newStyle.css" rel="stylesheet" type="text/css" />

    <!-- Chart js -->
    <script src="<?= base_url() ?>/assets/js/chart.js"></script>


    <!-- Chart label -->
    <script src="<?= base_url() ?>/assets/js/chartjs-plugin-datalabels.js"></script>

    <!-- Sorting CDN  -->
    <script src="<?= base_url() ?>/assets/js/jquery-ui.min.js"></script>

    <!-- jQuery Validation Plugin -->
    <script src="<?= base_url() ?>/assets/js/jquery.validate.min.js"></script>
    <!-- jQuery Steps Plugin -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/jquery.steps.css">
    <script src="<?= base_url() ?>/assets/js/jquery.steps.min.js"></script>

    <link href="<?= base_url() ?>/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <style>
        .dt-buttons {
            padding-top: 5px !important;
        }
    </style>
    <style>
        .dropdown-box {
            align-content: center;
        }

        .vertical-collpsed .vertical-menu {
            min-height: 100%;
            height: auto;
            /* padding-bottom: 100px !important; */
        }

        .simplebar-content {
            /* background: #2a323c !important; */
        }

        .badgee {
            background-color: #dee2e6;
            border: 1px solid #adb5bd;
            border-radius: 4px !important;
            margin: 3px !important;
            padding: 3px 8px !important;
            color: black;
        }

        /* #toolbarContainer {
            display: none !important;
        } */

        .item-bg:not(.checked):hover .edit-icon {
            visibility: visible;
        }
    </style>

    <!-- DATE range picker -->
    <style>
        .daterangepicker {
            width: auto !important;
            min-width: unset !important;
        }

        .dateFilterIcon {
            margin-right: 6px !important;
            border-left: none;
            background: white !important;
            color: #02c39a !important;
            font-size: 21px !important;
            height: 32px !important;
        }

        .dateRangeFilterInput {
            height: 32px !important;
            background-color: white !important;
        }
    </style>
</head>

<body class="sidebar-enable vertical-collpsed">
    <!-- <body data-layout="horizontal" data-topbar="light"> -->
    <!-- Begin page -->
    <div id="preloader">
        <div id="status">
            <div class="spinner">
                <i class="ri-loader-line spin-icon"></i>
            </div>
        </div>
    </div>
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="<?= base_url('dashboard') ?>" class="logo logo-dark">
                            <span class="logo-sm">
                                <i class=" fas fa-ice-cream fs-3"></i>
                            </span>
                            <span class="logo-lg text-uppercase">
                                POS Icecream
                            </span>
                        </a>
                        <a href="<?= base_url('dashboard') ?>" class="logo logo-light">
                            <span class="logo-sm pt-2">
                                <i class=" fas fa-ice-cream fs-3 text-danger"></i>
                            </span>
                            <span class="logo-lg text-white text-uppercase">
                                POS Icecream
                            </span>
                        </a>
                    </div>
                    <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect"
                        id="vertical-menu-btn" onclick="">
                        <i class="ri-menu-2-line align-middle"></i>
                    </button>
                </div>

                <div class="d-flex">
                </div>

                <div class="d-flex">
                    <div id="google_translate_element"></div>

                    <div class="d-flex justify-content-center align-items-center me-3">

                        <?php
                        $perm = db_connect()->table('permissions')->getWhere(['menu_code' => 2, 'status' => 1])->getRow();
                        $arrray = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];
                        if (in_array($USER_ID, $arrray) || $USER_ROLE == 'admin') {
                            ?>
                            <!-- BILLS -->
                            <button class="btn btn-sm btn-primary"
                                onclick="window.open('<?= base_url('bills/new-bill') ?>','_self');">
                                <i class="fas fa-plus pe-1"></i> New Bill
                            </button>
                        <?php } ?>

                    </div>
                    <!-- Notifications start -->
                    <button type="button" class="btn header-item noti-icon waves-effect d-none"
                        id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ri-notification-3-line"></i>
                        <span class="noti-dot" id="notificationRedIcon"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                        aria-labelledby="page-header-notifications-dropdown"
                        style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate3d(0px, 72px, 0px);"
                        data-popper-placement="bottom-end">
                        <div class="p-3">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0"> Notifications </h6>
                                </div>
                                <div class="col-auto">
                                    <a href="javascript:void(0)" data-bs-toggle="offcanvas"
                                        onclick="getNotifications(true);" data-bs-target="#offcanvasRight"
                                        aria-controls="offcanvasRight" class="small">
                                        View All
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div data-simplebar="init" style="max-height: 250px;" class="simplebar-scrollable-y">
                            <div class="simplebar-wrapper" style="margin: 0px;">
                                <div class="simplebar-height-auto-observer-wrapper">
                                    <div class="simplebar-height-auto-observer"></div>
                                </div>
                                <div class="simplebar-mask">
                                    <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                                        <div class="simplebar-content-wrapper" tabindex="0" role="region"
                                            aria-label="scrollable content"
                                            style="height: auto; overflow: hidden scroll;">
                                            <div class="simplebar-content" style="padding: 0px;"
                                                id="fetchedNotifications">
                                                <p class="p-3">No Notifications Yet</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="simplebar-placeholder" style="width: 318px; height: 362px;"></div>
                            </div>
                            <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
                                <div class="simplebar-scrollbar" style="width: 0px; display: none;"></div>
                            </div>
                            <div class="simplebar-track simplebar-vertical" style="visibility: visible;">
                                <div class="simplebar-scrollbar"
                                    style="height: 146px; display: block; transform: translate3d(0px, 0px, 0px);"></div>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <div class="d-grid">
                                <a class="btn btn-sm btn-link font-size-14 text-center" href="javascript:void(0)"
                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                                    aria-controls="offcanvasRight" onclick="getNotifications(true);">
                                    <i class="mdi mdi-arrow-right-circle me-1"></i> View More...
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- Notifications end -->
                    <div class="dropdown d-none d-lg-inline-block ms-1">
                        <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                            <i class="ri-fullscreen-line"></i>
                        </button>
                    </div>
                    <div class="dropdown d-inline-block user-dropdown">
                        <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-none d-xl-inline-block ms-1">
                                <?= ucfirst($USER_NAME ?: 'User') ?>
                            </span>
                            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                            <i class=" fas fa-user-alt d-xl-none d-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="<?= base_url() ?>profile"><i
                                    class="ri-user-line align-middle me-1"></i> Profile</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="<?= base_url() ?>logout"><i
                                    class="ri-shut-down-line align-middle me-1 text-danger"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">

            <div data-simplebar class="h-100">

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <!-- Profit and Loss -->
                        <!-- <li class="d-none">
                            <a href="<?= base_url('profitandloss') ?>" class="has-arrow waves-effect">
                                <i class="mdi mdi-chart-areaspline"></i>
                                <span>P & L</span>
                            </a>
                            <ul class="sub-menu mm-collapse" aria-expanded="false">
                                <li><a href="<?= base_url('profitandloss') ?>">P & L Dashboard</a></li>
                                <li><a href="<?= base_url('expense') ?>">Expenses</a></li>
                                <li><a href="<?= base_url('expense/settings') ?>">Expenses Settings</a></li>
                            </ul>
                        </li> -->




                        <?php
                        $perm = db_connect()->table('permissions')->getWhere(['menu_code' => 1, 'status' => 1])->getRow();
                        $arrray = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];
                        if (in_array($USER_ID, $arrray) || $USER_ROLE == 'admin') {
                            ?>
                            <!-- DASHBOARD -->
                            <li class="">
                                <a href="<?= base_url('dashboard') ?>" class="waves-effect">
                                    <i class="ri-dashboard-line"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                        <?php } ?>

                        <?php
                        $perm = db_connect()->table('permissions')->getWhere(['menu_code' => 2, 'status' => 1])->getRow();
                        $arrray = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];
                        if (in_array($USER_ID, $arrray) || $USER_ROLE == 'admin') {
                            ?>
                            <!-- BILLS -->
                            <li class="">
                                <a href="<?= base_url('bills') ?>" class="waves-effect">
                                    <i class=" fas fa-file-invoice-dollar"></i>
                                    <span>Bills</span>
                                </a>
                            </li>
                        <?php } ?>

                        <?php
                        $perm = db_connect()->table('permissions')->getWhere(['menu_code' => 5, 'status' => 1])->getRow();
                        $arrray = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];
                        if (in_array($USER_ID, $arrray) || $USER_ROLE == 'admin') {
                            ?>
                            <!-- REPORTS -->
                            <li class="">
                                <a href="<?= base_url('reports') ?>" class="waves-effect">
                                    <i class="mdi mdi-chart-areaspline"></i>
                                    <span>Reports</span>
                                </a>
                            </li>
                        <?php } ?>
                        <?php
                        $perm = db_connect()->table('permissions')->getWhere(['menu_code' => 3, 'status' => 1])->getRow();
                        $arrray = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];
                        if (in_array($USER_ID, $arrray) || $USER_ROLE == 'admin') {
                            ?>
                            <!-- REPORTS -->
                            <li class="">
                                <a href="<?= base_url('inventory') ?>" class="waves-effect">
                                    <i class="fas fa-boxes"></i>
                                    <span> Inventory</span>
                                </a>
                            </li>
                        <?php } ?>


                        <?php if ($USER_ROLE == 'adminz') { ?>
                            <!-- Products -->
                            <!-- <li class="">
                                <a href="<?= base_url('products') ?>" class="waves-effect">
                                    <i class=" fas fa-box-open"></i>
                                    <span>Products</span>
                                </a>
                            </li> -->
                        <?php } ?>

                        <li class="">
                            <a href="<?= base_url('profile') ?>" class="waves-effect">
                                <i class="fas fa-user"></i>
                                <span>Profile</span>
                            </a>
                        </li>

                        <?php if ($USER_ROLE == 'admin') { ?>
                            <li class="">
                                <a href="<?= base_url('staffs') ?>" class="waves-effect">
                                    <i class="fas fa-users"></i>
                                    <span>Staffs</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="<?= base_url('settings') ?>" class="waves-effect">
                                    <i class="fas fa-cog"></i>
                                    <span>Settings</span>
                                </a>
                            </li>
                        <?php } ?>

                    </ul>
                    <!-- Left Menu End -->
                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- ========== Left Sidebar End ========== -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">