<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>
        POS |
        <?= $title ?? 'Dashboard' ?>
    </title>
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

    <!-- jquery.vectormap map -->
    <script
        src="<?= base_url() ?>/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script
        src="<?= base_url() ?>/assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-us-merc-en.js"></script>
    <!-- App js -->
    <script src="<?= base_url() ?>/assets/js/app.js"></script>
    <script src="<?= base_url() ?>/assets/js/script.js"></script>


    <style>
        /* #toolbarContainer {
            display: none !important;
        } */
    </style>

    <style>
        #leftSection {
            background: #f7f6f6ff !important;
            min-height: 100dvh !important;
        }

        #rightSection {
            background: white !important;
            min-height: 100dvh !important;
        }

        .pos-title {
            font-size: 10px !important;
            margin-bottom: 2px !important;
            padding-left: 14px !important;
        }
    </style>


    <!-- MENU CSS -->
    <style>
        /* MENU WRAPPER */
        .menu-wrapper {
            padding: 6px 0;
        }

        .menu-wrapper-container {
            display: flex;
            align-items: center;
            position: relative;
        }

        /* SCROLL AREA */
        .menu-scroll {
            overflow-x: auto;
            flex: 1;
            scrollbar-width: none;
        }

        .menu-scroll::-webkit-scrollbar {
            display: none;
        }

        .menu-row {
            display: flex;
            gap: 10px;
            white-space: nowrap;
            padding: 4px 16px;
        }

        /* MENU BUTTON STYLE */
        .menu-btn {
            border: 1px solid #e5e7eb;
            padding: 4px 12px;
            border-radius: 4px;
            background: transparent;
            font-weight: 500;
            font-size: 13px;
            color: #374151;
            transition: all 0.2s ease;
        }

        /* Hover */
        .menu-btn:hover {
            background: #f3f4f6;
        }

        /* Active */
        .menu-btn.active {
            background: #81c784;
            border-color: #5fa362;
            color: white;
            font-weight: 600;
        }

        /* ARROW BUTTONS */
        .menu-arrow {
            height: 34px;
            width: 34px;
            min-width: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 8px !important;
            color: #6b7280 !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            transition: 0.2s;
        }

        .menu-arrow:hover {
            background: #f9fafb !important;
        }
    </style>

    <!-- CATEGORY CSS -->
    <style>
        /* CATEGORY WRAPPER */
        .menu-category-wrapper {
            padding: 6px 0;
        }

        .menu-category-wrapper-container {
            display: flex;
            align-items: center;
            position: relative;
        }

        /* SCROLL AREA */
        .menu-category-scroll {
            overflow-x: auto;
            flex: 1;
            scrollbar-width: none;
        }

        .menu-category-scroll::-webkit-scrollbar {
            display: none;
        }

        .menu-category-row {
            display: flex;
            gap: 10px;
            white-space: nowrap;
            padding: 4px 16px;
        }

        /* CATEGORY BUTTON */
        .menu-category-btn {
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            background: transparent;
            padding: 4px 12px;
            font-weight: 500;
            font-size: 13px;
            color: #374151;
            transition: 0.2s;
        }

        /* Hover */
        .menu-category-btn:hover {
            background: #f3f4f6;
        }

        /* Active */
        .menu-category-btn.active {
            background: #81c784;
            border-color: #5fa362;
            color: white;
            font-weight: 600;
        }

        /* ARROWS */
        .menu-category-arrow {
            height: 34px;
            width: 34px;
            min-width: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 8px !important;
            color: #6b7280 !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .menu-category-arrow:hover {
            background: #f9fafb !important;
        }
    </style>

    <!-- PRODUCTS CSS -->
    <style>
        /* WRAPPER */
        .products-wrapper {
            padding: 8px 12px;

        }

        .products-wrapper-container {
            margin-top: 10px;
            height: 75dvh !important;
            overflow-y: scroll;
            overflow-x: hidden;
            scrollbar-width: thin;
        }

        .product-card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: white;
            padding: 8px;
            transition: 0.2s;
            height: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
        }


        /* IMAGE */
        .product-image img {
            width: 100%;
            height: 95px;
            object-fit: contain;
            border-radius: 6px;
        }


        /* INFO */
        .product-info {
            margin-top: 6px;
            text-align: center;
        }

        .product-name {
            font-size: 13px;
            font-weight: 600;
            color: #374151;

            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 38px;
        }

        .product-price {
            font-size: 13px;
            font-weight: 700;
            color: #ef4444;
        }


        /* ADD BUTTON */
        .add-btn {
            margin-top: 3px;
            border: none;
            background: #b9f6ca;
            color: #065f46;
            border-radius: 6px;
            padding: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
            text-transform: uppercase;
        }

        .add-btn:hover {
            background: #81c784;
            color: white;
        }

        /* LIST VIEW GRID */
        .products-wrapper-container[data-view="list-view"] .row {
            display: flex;
            flex-wrap: wrap;
        }

        /* MOBILE + TABLET = 2 columns */
        .products-wrapper-container[data-view="list-view"] .col-6,
        .products-wrapper-container[data-view="list-view"] .col-md-4,
        .products-wrapper-container[data-view="list-view"] .col-lg-2 {
            flex: 0 0 50%;
            max-width: 50%;
        }

        /* DESKTOP = 3 columns */
        @media screen and (min-width: 992px) {

            .products-wrapper-container[data-view="list-view"] .col-6,
            .products-wrapper-container[data-view="list-view"] .col-md-4,
            .products-wrapper-container[data-view="list-view"] .col-lg-2 {
                flex: 0 0 33.3333%;
                max-width: 33.3333%;
            }
        }



        /* LIST PRODUCT CARD */
        .products-wrapper-container[data-view="list-view"] .product-card {
            flex-direction: row;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
        }


        /* 🔥 REMOVE IMAGE */
        .products-wrapper-container[data-view="list-view"] .product-image {
            display: none;
        }


        /* INFO FULL WIDTH */
        .products-wrapper-container[data-view="list-view"] .product-info {
            text-align: start;
            flex: 1;
            margin: 0;
        }


        /* NAME BIGGER */
        .products-wrapper-container[data-view="list-view"] .product-name {
            font-size: 15px;
            min-height: auto !important;

        }


        /* ADD BUTTON RIGHT */
        .products-wrapper-container[data-view="list-view"] .add-btn {
            margin: 0;
            padding: 5px 16px;
        }



        .product-view-btn {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: white;
        }

        .product-view-btn.active {
            background: #81c784 !important;
            border-color: #81c784 !important;
            color: white !important;
        }
    </style>

    <!-- CART CSS -->
    <style>
        /* ====================== */
        /* CART WRAPPER */
        /* ====================== */

        .cart-wrapper {
            background: #fff;
            height: calc(100dvh - 0px);
            display: flex;
            flex-direction: column;
            border-left: 1px solid #e5e7eb;
        }


        /* ====================== */
        /* ORDER TYPE */
        /* ====================== */

        .cart-order-type {
            display: flex;
            gap: 10px;
            padding: 12px;
        }

        .order-type-btn {
            flex: 1;
            padding: 10px;
            border: 1px solid #00acc1;
            background: white;
            color: #00acc1;
            font-weight: 600;
            border-radius: 6px;
        }

        .order-type-btn.active {
            background: #00acc1;
            color: white;
        }


        /* ====================== */
        /* ITEMS LIST */
        /* ====================== */

        .cart-items-wrapper {
            flex: 1;
            background: #f9fafb;
            padding: 10px 14px;
            overflow: hidden;
        }

        .cart-title {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .cart-items {
            height: 100%;
            overflow-y: auto;
        }

        .cart-empty {
            text-align: center;
            color: #6b7280;
            margin-top: 80px;
            font-size: 16px;
        }


        /* ====================== */
        /* FOOTER */
        /* ====================== */

        .cart-footer {
            padding: 14px;
            border-top: 1px solid #e5e7eb;
            background: #fff;
        }

        .bill-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .bill-row.total {
            font-size: 18px;
            font-weight: 700;
        }

        .cart-actions {
            display: flex;
            gap: 10px;
            margin-top: 12px;
        }

        .cart-actions button {
            flex: 1;
        }

        @media screen and (max-width: 991px) {
            #rightSection {
                display: none;
            }
        }

        @media screen and (max-width: 1200px) {
            /* #leftSection {
                width: 60%;
            }

            #rightSection {
                width: 40%;
            } */
        }
    </style>

    <style>
        .floating-cart-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #00acc1;
            color: white;
            border: none;
            font-size: 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            z-index: 1050;
        }

        .cart-modal-full {
            max-width: 100%;
            margin: 0;
            height: 100%;
        }

        .cart-modal-full .modal-content {
            height: 100%;
            border-radius: 0;
        }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #d9534f;
            color: white;
            border-radius: 50%;
            min-width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
        }
    </style>

    <style>
        .order-item {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 0.75rem;
            margin-bottom: 0.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            background: #f4f8f4;
            color: #1b5e20;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .qty-btn:hover {
            background: #b9f6ca;
            transform: scale(1.05);
        }

        .remove-item {
            background: none;
            border: none;
            color: #d9534f;
            padding: 0 0.5rem;
            cursor: pointer;
        }

        .trash-icon {
            width: 1em;
            height: 1em;
        }

        .cart-customer-details {
            /* padding: 4px 18px !important; */
        }

        .customer-input-div {
            display: flex;
        }

        .customer-input-div button {
            width: 10% !important;
        }
    </style>

    <style>
        @media screen and (max-width: 991px) {
            .select2-container {
                z-index: 1100;
            }
        }
    </style>

    <!-- BACK BUTTON -->
    <style>
        #posBackBar {
            position: fixed;
            top: -60px;
            left: 0;
            width: 100%;
            height: 60px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-left: 20px;
            z-index: 9999;
            transition: top 0.3s ease;
        }

        .pos-back-btn {
            border-radius: 5px;
            font-weight: 600;
        }
    </style>

    <!-- PAYMENT CSS -->
    <style>
        /* Modal Styling */
        .payment-body {
            padding: 25px;
        }

        /* Payable Section */
        .payable-label {
            font-size: 12px;
            letter-spacing: 1px;
            color: #8a8a8a;
        }

        .payable-amount {
            font-size: 40px;
            font-weight: 700;
            color: #00a8b5;
        }

        /* Toggle */
        .payment-toggle {
            display: flex;
            border: 2px solid #00a8b5;
            border: 2px solid #00a4fe;
            border-radius: 8px;
            overflow: hidden;
        }

        .payment-toggle button {
            flex: 1;
            padding: 10px;
            border: none;
            background: white;
            color: #00a8b5;
            color: #00a4fe;
            font-weight: 600;
            transition: 0.3s;
        }

        .payment-toggle button.active {
            background: #00a8b5;
            background: #00a4fe;
            color: white;
        }

        /* Payment Row */
        .payment-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 50px;
            gap: 12px;
            align-items: center;
        }


        /* Inputs */
        .payment-input {
            height: 45px;
            border-radius: 8px;
            border: 1px solid #e2e2e2;
            font-weight: 500;
        }

        /* Change Text */
        .change-text {
            font-size: 14px;
            font-weight: 600;
            color: #28a745;
            margin-top: 5px;
        }

        /* Split Row */
        .split-row {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 10px;
        }

        /* Remove Button */
        .removeSplitRow {
            height: 40px;
            width: 40px;
            border-radius: 8px;
            padding: 0;
            font-size: 18px;
        }


        /* Add Payment Button */
        .btn-add-payment {
            border: 1px dashed #00a8b5;
            color: #00a8b5;
            width: 100%;
            margin-top: 10px;
            border-radius: 8px;
        }

        /* Balance Footer */
        .sticky-bottom {
            background: #f4f6f8;
            padding: 15px;
        }

        #balanceAmount {
            font-size: 26px;
        }
    </style>


</head>

<body>

    <div id="posBackBar">
        <button onclick="window.history.back()" class="btn btn-secondary pos-back-btn">
            ← Back
        </button>
    </div>
    <div class="container-fluid p-0">

        <div class="row m-0">
            <!-- PRODUCT SECTION -->
            <div class="col-lg-8 px-0" id="leftSection">


                <!-- MENU ROW -->
                <div class="menu-wrapper mt-2">
                    <p class="text-muted fw-bold text-uppercase pos-title">Menu</p>
                    <div class="menu-wrapper-container">
                        <button type="button" class="btn menu-arrow" id="leftMenuArrow">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div class="menu-scroll" id="menuScroll">
                            <div class="menu-row">

                                <?php foreach ($menuProducts as $i => $menuData): ?>
                                    <button class="menu-btn <?= $i == 0 ? 'active' : '' ?>"
                                        data-menu="<?= $menuData['menu']['id'] ?>">
                                        <?= ucfirst($menuData['menu']['name']) ?>
                                    </button>
                                <?php endforeach; ?>

                            </div>
                        </div>
                        <button type="button" class="btn menu-arrow" id="rightMenuArrow">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>


                <!-- CATEGORY ROW -->
                <div class="menu-category-wrapper mt-0">
                    <p class="text-muted fw-bold text-uppercase pos-title">Category</p>
                    <div class="menu-category-wrapper-container">
                        <button type="button" class="btn menu-category-arrow" id="leftCategoryArrow">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <div class="menu-category-scroll">
                            <?php foreach ($menuProducts as $i => $menuData): ?>
                                <div class="menu-category-row <?= $i == 0 ? '' : 'd-none' ?>"
                                    id="menu-<?= $menuData['menu']['id'] ?>">
                                    <?php foreach ($menuData['categories'] as $cIndex => $catData): ?>
                                        <button
                                            class="menu-category-btn shadow <?= ($i == 0 && $cIndex == 0) ? 'active' : '' ?>"
                                            data-category="<?= $catData['category']['id'] ?>">
                                            <?= ucfirst($catData['category']['name']) ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn menu-category-arrow" id="rightCategoryArrow">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- PRODUCTS ROW -->
                <div class="products-wrapper">
                    <div class="d-flex justify-content-between ">
                        <p class="text-muted fw-bold text-uppercase pos-title" style="padding-left: 5px !important;">
                            Products
                        </p>

                        <div class="btn-group btn-group-sm me-3">
                            <button class="btn product-view-btn active" id="cardViewBtn">
                                <i class="ri-layout-grid-line"></i>
                            </button>
                            <button class="btn product-view-btn" id="listViewBtn">
                                <i class="ri-list-check"></i>
                            </button>
                        </div>
                    </div>
                    <div class="products-wrapper-container" data-view="card-view">
                        <?php foreach ($menuProducts as $mIndex => $menuData): ?>
                            <?php foreach ($menuData['categories'] as $cIndex => $catData): ?>
                                <div class="product-group <?= ($mIndex == 0 && $cIndex == 0) ? '' : 'd-none' ?>"
                                    id="category-<?= $catData['category']['id'] ?>">
                                    <div class="row g-2">
                                        <?php foreach ($catData['products'] as $product): ?>
                                            <div class="col-6 col-md-4 col-lg-2">
                                                <div class="product-card" data-product="<?= $product['id'] ?>"
                                                    data-name="<?= esc($product['name']) ?>"
                                                    data-price="<?= $product['selling_price'] ?>"
                                                    data-tax-id="<?= $product['tax_id'] ?? 0 ?>"
                                                    data-is-manual-inventory="<?= $product['is_manual_inventory'] ?? 0 ?>"
                                                    data-is-tax-inclusive="<?= $product['is_tax_inclusive'] ?? 0 ?>">
                                                    <div class="product-image">
                                                        <img src="<?= !empty($product['image_file']) ? base_url($product['image_file']) : base_url($defaultImage) ?>"
                                                            class="">
                                                    </div>
                                                    <div class="product-info">
                                                        <div class="product-name">
                                                            <?= $product['name'] ?>
                                                        </div>
                                                        <div class="product-price">
                                                            ₹
                                                            <?= number_format($product['selling_price'], 2) ?>
                                                        </div>
                                                    </div>
                                                    <button class="add-btn">Add</button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                </div>


            </div>

            <!-- CART SECTION -->
            <div class="col-lg-4 px-0" id="rightSection">
                <div class="cart-wrapper">
                    <!-- CART CUSTOMER DETAILS -->
                    <div class="cart-customer-details">

                        <div class="form-group mb-2">
                            <label class="form-label ms-2 mt-2">Customer</label>
                            <div class="row m-0">
                                <div class="col-10">

                                    <select id="customerSelect" class="form-select select2">
                                        <option value=""></option>
                                        <?php if (!empty($customers)) { ?>
                                            <?php foreach ($customers as $row) { ?>
                                                <option value="<?= $row->id ?>" <?= $row->id == $bill->customer_id ? "selected" : "" ?>><?= ucfirst($row->name ?: '') . ' ' . ($row->mobile_number ?? '') ?>
                                                </option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-info w-100" id="addCustomerButton">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>


                    </div>

                    <!-- ORDER TYPE -->
                    <div class="cart-order-type">
                        <button class="order-type-btn <?= $bill->order_type == 1 ? 'active' : '' ?>"
                            data-type="dine_in">Dine In</button>
                        <button class="order-type-btn <?= $bill->order_type == 0 ? 'active' : '' ?>"
                            data-type="take_away">Take Away</button>
                    </div>


                    <!-- SELECTED ITEMS -->
                    <div class="cart-items-wrapper">

                        <p class="cart-title">Selected Items</p>

                        <div class="cart-items" id="cartItems">

                            <div class="cart-empty">
                                No items added yet
                            </div>

                        </div>

                    </div>


                    <!-- BILLING FOOTER -->
                    <div class="cart-footer">

                        <div class="bill-row">
                            <span>Subtotal</span>
                            <span id="subTotal">₹0</span>
                        </div>

                        <div class="bill-row">
                            <span>Tax</span>
                            <span id="taxTotal">₹0</span>
                        </div>

                        <hr>

                        <div class="bill-row total">
                            <span>Total</span>
                            <span id="grandTotal">₹0</span>
                        </div>


                        <div class="cart-actions">
                            <button class="btn btn-outline-secondary"
                                onclick="window.open('<?= base_url('bills') ?>','_self');">Back</button>
                            <button class="btn btn-outline-success" id="saveAndNew">Update Bill</button>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        <!-- FLOATING CART BUTTON -->
        <button class="floating-cart-btn d-lg-none" id="floatingCartButton">
            <i class="ri-shopping-cart-line"></i>
            <span class="cart-badge d-none" id="cartBadge">0</span>
        </button>


        <!-- CART FULLSCREEN MODAL -->
        <div class="modal fade" id="cartModal">
            <div class="modal-dialog modal-dialog-centered modal-xl cart-modal-full">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Your Cart</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-0">
                        <!-- LOAD SAME CART HERE -->
                        <div id="mobileCartContainer"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAYMENT DETAILS MODEL -->
        <div id="paymentDetailsModal" class="modal fade custom-content" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-fullscreen-md-down">
                <div class="modal-content">

                    <div class="modal-header bg-primary">
                        <h4 class="modal-title text-white text-uppercase">Payment Details</h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body payment-body">

                        <div class="text-center mb-4">
                            <div class="payable-label">TOTAL PAYABLE</div>
                            <div class="payable-amount" id="totalAmountToPay">₹0.00</div>
                        </div>

                        <!-- Payment Toggle -->
                        <div class="payment-toggle mb-4">
                            <button class="payment-type-btn active" data-type="full">FULL</button>
                            <button class="payment-type-btn" data-type="split">SPLIT</button>
                        </div>

                        <!-- FULL PAYMENT -->
                        <div id="fullPaymentSection" style="display:none">

                            <div class="payment-row">

                                <select id="fullPaymentMode" class="form-select payment-input">
                                    <option value="">Select Mode</option>
                                    <?php foreach ($paymentModes as $mode) { ?>
                                        <option value="<?= $mode->id ?>">
                                            <?= ucfirst($mode->name) ?>
                                        </option>
                                    <?php } ?>
                                </select>

                                <input type="number" id="fullPaidAmount" class="form-control payment-input"
                                    placeholder="Amount">

                                <input type="number" id="fullCashGiven"
                                    class="form-control payment-input cash-extra d-none" placeholder="Cash Given">

                            </div>

                            <div class="change-text d-none" id="fullChangeWrapper">
                                Change: <span id="fullChangeAmount">₹0.00</span>
                            </div>

                        </div>

                        <!-- SPLIT PAYMENT -->
                        <div id="splitPaymentSection" style="display:none">

                            <div id="splitRows"></div>

                            <button class="btn btn-add-payment" id="addSplitRow">
                                + Add Payment
                            </button>

                        </div>

                    </div>


                    <div class="sticky-bottom bg-light border-top p-2 text-center">
                        <div class="small text-muted">BALANCE</div>
                        <div class="h4 fw-bold text-danger mb-0" id="balanceAmount">
                            ₹0
                        </div>
                    </div>



                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" id="finishBillButton">Finish</button>
                    </div>

                </div>
            </div>
        </div>



        <!-- CUSTOMER MODEL -->
        <div id="customerModelMd" class="modal fade custom-content" data-backdrop="static" data-keyboard="false"
            role="dialog">
            <div class="modal-dialog modal-md">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h4 id="myModalLabel" class="modal-title m-0 text-white text-uppercase">
                            ADD CUSTOMER
                        </h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="addCustomerForm">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="customerName" class="form-label"> <span class="text-danger">*
                                                </span> Customer
                                                Name</label>
                                            <input type="text" name="name" id="customerName" class="form-control"
                                                placeholder="Enter Customer Name">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="mobileNumber" class="form-label"> <span class="text-danger">*
                                                </span> Mobile
                                                Number</label>
                                            <input type="text" name="mobile_number" id="mobileNumber"
                                                class="form-control" placeholder="Enter Customer Name">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-end ">
                            <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Close</button>
                            <button class="btn btn-primary" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>



    <!-- DECLARATIVES -->
    <script>
        const storeTaxes = <?= json_encode($taxes) ?>;
        let storedCustomers = <?= json_encode($customers) ?>;

        let cartItems = <?= !empty($billItems) ? json_encode($billItems) : '[]' ?>;

        let orderType = '<?= $bill->order_type == 1 ? 'dine_in' : 'take_away' ?>';
        let selectedPaymentType = null;
        let existingPayments = <?= !empty($paymentDetails) ? json_encode($paymentDetails) : '[]' ?>;

        $(document).ready(() => {
            setTimeout(() => {
                renderCart();
            }, 100);
        });

    </script>

    <!-- MENU SCRIPTS -->
    <script>
        const menuScroll = document.getElementById("menuScroll");
        const leftMenuArrow = document.getElementById("leftMenuArrow");
        const rightMenuArrow = document.getElementById("rightMenuArrow");

        const menuScrollAmount = 220;

        /* Scroll buttons */
        leftMenuArrow.addEventListener("click", () => {
            menuScroll.scrollBy({
                left: -menuScrollAmount,
                behavior: "smooth"
            });
        });

        rightMenuArrow.addEventListener("click", () => {
            menuScroll.scrollBy({
                left: menuScrollAmount,
                behavior: "smooth"
            });
        });


        function updateMenuArrows() {

            const maxScrollLeft =
                menuScroll.scrollWidth - menuScroll.clientWidth;

            if (menuScroll.scrollLeft <= 5) {
                leftMenuArrow.style.display = "none";
            } else {
                leftMenuArrow.style.display = "flex";
            }

            if (menuScroll.scrollLeft >= maxScrollLeft - 5) {
                rightMenuArrow.style.display = "none";
            } else {
                rightMenuArrow.style.display = "flex";
            }
        }

        /* Events */
        menuScroll.addEventListener("scroll", updateMenuArrows);
        window.addEventListener("resize", updateMenuArrows);
        window.addEventListener("load", updateMenuArrows);


        document.querySelectorAll(".menu-btn").forEach(btn => {

            btn.addEventListener("click", function () {

                document.querySelectorAll(".menu-btn")
                    .forEach(b => b.classList.remove("active"));

                this.classList.add("active");

                this.scrollIntoView({
                    behavior: "smooth",
                    inline: "center"
                });

            });

        });



    </script>

    <!-- CATEGORY SCRIPTS -->
    <script>
        const categoryScroll = document.querySelector(".menu-category-scroll");
        const leftCategoryArrow = document.getElementById("leftCategoryArrow");
        const rightCategoryArrow = document.getElementById("rightCategoryArrow");

        const categoryScrollAmount = 220;

        leftCategoryArrow.addEventListener("click", () => {
            categoryScroll.scrollBy({
                left: -categoryScrollAmount,
                behavior: "smooth"
            });
        });

        rightCategoryArrow.addEventListener("click", () => {
            categoryScroll.scrollBy({
                left: categoryScrollAmount,
                behavior: "smooth"
            });
        });

        function updateCategoryArrows() {

            const maxScroll =
                categoryScroll.scrollWidth - categoryScroll.clientWidth;

            if (categoryScroll.scrollLeft <= 5) {
                leftCategoryArrow.style.display = "none";
            } else {
                leftCategoryArrow.style.display = "flex";
            }

            if (categoryScroll.scrollLeft >= maxScroll - 5) {
                rightCategoryArrow.style.display = "none";
            } else {
                rightCategoryArrow.style.display = "flex";
            }
        }

        categoryScroll.addEventListener("scroll", updateCategoryArrows);
        window.addEventListener("load", updateCategoryArrows);
        window.addEventListener("resize", updateCategoryArrows);


        document.querySelectorAll(".menu-btn").forEach(btn => {

            btn.addEventListener("click", function () {

                let menuId = this.dataset.menu;

                document.querySelectorAll(".menu-btn")
                    .forEach(b => b.classList.remove("active"));

                this.classList.add("active");

                document.querySelectorAll(".menu-category-row")
                    .forEach(row => row.classList.add("d-none"));

                let activeRow = document.getElementById("menu-" + menuId);

                if (activeRow) {

                    activeRow.classList.remove("d-none");

                    categoryScroll.scrollLeft = 0;

                    /* 👉 Activate FIRST CATEGORY */
                    let firstCategoryBtn = activeRow.querySelector(".menu-category-btn");

                    if (firstCategoryBtn) {

                        document.querySelectorAll(".menu-category-btn")
                            .forEach(b => b.classList.remove("active"));

                        firstCategoryBtn.classList.add("active");

                        /* 🔥 IMPORTANT */
                        let firstCategoryId = firstCategoryBtn.dataset.category;
                        showProductsByCategory(firstCategoryId);
                    }
                }

                updateCategoryArrows();
            });

        });

        document.querySelectorAll(".menu-category-btn").forEach(btn => {

            btn.addEventListener("click", function () {

                let categoryId = this.dataset.category;

                document.querySelectorAll(".menu-category-btn")
                    .forEach(b => b.classList.remove("active"));

                this.classList.add("active");

                this.scrollIntoView({
                    behavior: "smooth",
                    inline: "center"
                });

                /* 🔥 Show products */
                showProductsByCategory(categoryId);
            });

        });




    </script>

    <!-- PRODUCTS SCRIPTS -->
    <script>

        function showProductsByCategory(categoryId) {
            /* Hide all products */
            document.querySelectorAll(".product-group")
                .forEach(group => group.classList.add("d-none"));

            /* Show selected */
            let activeGroup = document.getElementById("category-" + categoryId);
            if (activeGroup) {
                activeGroup.classList.remove("d-none");
            }
        }


        document.querySelectorAll(".menu-category-btn").forEach(btn => {
            btn.addEventListener("click", function () {
                let categoryId = this.dataset.category;
                /* CATEGORY ACTIVE */
                document.querySelectorAll(".menu-category-btn")
                    .forEach(b => b.classList.remove("active"));

                this.classList.add("active");
                /* SHOW PRODUCTS */
                document.querySelectorAll(".product-group")
                    .forEach(group => group.classList.add("d-none"));

                let activeGroup = document.getElementById("category-" + categoryId);
                if (activeGroup) {
                    activeGroup.classList.remove("d-none");
                }
            });
        });

        const container = document.querySelector(".products-wrapper-container");
        const cardBtn = document.getElementById("cardViewBtn");
        const listBtn = document.getElementById("listViewBtn");

        cardBtn.addEventListener("click", () => {
            container.setAttribute("data-view", "card-view");
            cardBtn.classList.add("active");
            listBtn.classList.remove("active");
        });

        listBtn.addEventListener("click", () => {
            container.setAttribute("data-view", "list-view");
            listBtn.classList.add("active");
            cardBtn.classList.remove("active");
        });


        document.querySelectorAll(".product-card").forEach(card => {
            card.addEventListener("click", function (e) {
                if (e.target.classList.contains("add-btn")) return;
                let productId = this.dataset.product;
                let name = this.dataset.name;
                let price = this.dataset.price;
                console.log("Selected:", productId, name, price);

                /* 👉 You will call cart add function here later */
            });

        });

        // document.querySelectorAll(".add-btn").forEach(btn => {
        //     btn.addEventListener("click", function (e) {
        //         e.stopPropagation();
        //         let card = this.closest(".product-card");
        //         let productId = card.dataset.product;
        //         console.log("Add clicked:", productId);
        //     });
        // });


        document.getElementById("cardViewBtn").onclick = () => {
            container.dataset.view = "card-view";
            cardViewBtn.classList.add("active");
            listViewBtn.classList.remove("active");
        };

        document.getElementById("listViewBtn").onclick = () => {
            container.dataset.view = "list-view";
            listViewBtn.classList.add("active");
            cardViewBtn.classList.remove("active");
        };






    </script>

    <!-- CART SCRIPTS -->
    <script>

        $('#floatingCartButton').click(function () {
            $('#cartModal').modal('show');
        });
        $('#cartModal').on('show.bs.modal', function () {
            $('#mobileCartContainer').append($('#rightSection .cart-wrapper'));
        });

        $('#cartModal').on('hidden.bs.modal', function () {
            $('#rightSection').append($('#mobileCartContainer .cart-wrapper'));
        });

    </script>

    <script>
        function addToCart(productId, name, price, taxId, isTaxInclusive, isManualInventory) {

            price = parseFloat(price);

            let existing = cartItems.find(p => p.id == productId);

            if (existing) {
                existing.quantity += 1;
            } else {
                cartItems.push({
                    id: productId,
                    name: name,
                    price: price,
                    quantity: 1,
                    taxId: parseInt(taxId),
                    isTaxInclusive: parseInt(isTaxInclusive),
                    isManualInventory: parseInt(isManualInventory),
                });
            }

            renderCart();
        }


        function removeCartItem(index) {
            index = parseInt(index);
            if (!cartItems[index]) return;
            cartItems.splice(index, 1);
            renderCart();
        }

        function getTaxPercentage(taxId) {
            if (!taxId) return 0;
            let tax = storeTaxes.find(t => t.id == taxId);
            return tax ? parseFloat(tax.percentage) : 0;
        }


        function calculateTotals() {

            let subtotal = 0;
            let totalTax = 0;

            cartItems.forEach(item => {

                let taxPercent = getTaxPercentage(item.taxId);

                let itemPrice = item.price;
                let qty = item.quantity;

                let itemSubtotal = itemPrice * qty;

                if (taxPercent > 0) {

                    if (item.isTaxInclusive == 1) {

                        let basePrice = itemPrice / (1 + taxPercent / 100);
                        let taxAmount = (itemPrice - basePrice) * qty;

                        subtotal += basePrice * qty;
                        totalTax += taxAmount;

                    } else {

                        let taxAmount = itemSubtotal * taxPercent / 100;

                        subtotal += itemSubtotal;
                        totalTax += taxAmount;
                    }

                } else {
                    subtotal += itemSubtotal;
                }

            });

            let grandTotal = subtotal + totalTax;

            document.getElementById("subTotal").innerText = formatCurrency(subtotal);
            document.getElementById("taxTotal").innerText = formatCurrency(totalTax);
            document.getElementById("grandTotal").innerText = formatCurrency(grandTotal);
        }



        function changeQuantity(index, type) {

            index = parseInt(index);

            if (!cartItems[index]) return;

            if (type === "increase") {
                cartItems[index].quantity++;
            }

            if (type === "decrease") {
                cartItems[index].quantity--;
                if (cartItems[index].quantity <= 0) {
                    removeCartItem(index);
                    return;
                }
            }

            renderCart();
        }


        function updateCartBadge() {

            // let totalQty = cartItems.reduce((sum, item) => sum + item.quantity, 0);
            let totalItems = cartItems.length;

            let badge = document.getElementById("cartBadge");

            if (!badge) return;

            badge.innerText = totalItems;

            badge.classList.toggle("d-none", totalItems === 0);
        }



        function renderCart() {

            const wrapper = document.getElementById('cartItems');

            if (!wrapper) return;

            wrapper.innerHTML = '';

            if (cartItems.length === 0) {
                wrapper.innerHTML = `<div class="cart-empty">No items added yet</div>`;
                calculateTotals();
                updateCartBadge();
                return;
            }

            cartItems.forEach((item, index) => {

                wrapper.insertAdjacentHTML("beforeend", `
                    <div class="order-item d-flex justify-content-between align-items-center mb-2">

                        <div>
                            <div class="fw-bold">${item.name}</div>
                            <small>${formatCurrency(item.price)}</small>
                        </div>

                        <div class="d-flex align-items-center">

                            <button class="remove-item" data-index="${index}">
                                <i class="fas fa-trash trash-icon"></i>
                            </button>

                            <div class="mx-2 d-flex align-items-center">

                                <button class="btn qty-btn qty-decrease" data-index="${index}">
                                   <i class="ri-subtract-line"></i>
                                </button>

                                <span class="mx-2">${item.quantity}</span>

                                <button class="btn qty-btn qty-increase" data-index="${index}">
                                    <i class="ri-add-line"></i>
                                </button>

                            </div>

                        </div>

                    </div>
                `);
            });

            calculateTotals();
            updateCartBadge();
        }


        // ADD PRODUCT TO CART
        document.addEventListener("click", function (e) {
            if (e.target.closest(".add-btn")) {
                let card = e.target.closest(".product-card");
                addToCart(
                    card.dataset.product,
                    card.dataset.name,
                    card.dataset.price,
                    card.dataset.taxId,
                    card.dataset.isTaxInclusive,
                    card.dataset.isManualInventory,
                );
            }
        });

        document.addEventListener("click", function (e) {

            let removeBtn = e.target.closest(".remove-item");
            if (removeBtn) {
                removeCartItem(removeBtn.dataset.index);
                return;
            }

            let incBtn = e.target.closest(".qty-increase");
            if (incBtn) {
                changeQuantity(incBtn.dataset.index, "increase");
                return;
            }

            let decBtn = e.target.closest(".qty-decrease");
            if (decBtn) {
                changeQuantity(decBtn.dataset.index, "decrease");
                return;
            }

        });



        $(document).on("click", ".order-type-btn", function () {
            $(".order-type-btn").removeClass("active");
            $(this).addClass("active");
            orderType = $(this).data("type");
        });



    </script>

    <!-- BILLING -->
    <script>

        function buildBillPayload(billType, paymentObj = null) {

            // Customer
            let customerId = document.getElementById("customerSelect")?.value || null;

            // Bill Items
            let items = cartItems.map(item => {

                let taxPercent = getTaxPercentage(item.taxId);
                let price = item.price;
                let qty = item.quantity;

                let baseAmount = 0;
                let taxAmount = 0;
                let lineTotal = 0;

                if (taxPercent > 0) {

                    if (item.isTaxInclusive == 1) {
                        let basePrice = price / (1 + taxPercent / 100);
                        baseAmount = basePrice * qty;
                        taxAmount = (price - basePrice) * qty;
                        lineTotal = price * qty;
                    } else {

                        baseAmount = price * qty;
                        taxAmount = baseAmount * taxPercent / 100;
                        lineTotal = baseAmount + taxAmount;
                    }

                } else {
                    baseAmount = price * qty;
                    lineTotal = baseAmount;
                }

                return {
                    product_id: item.id,
                    price: price,
                    quantity: qty,
                    tax_id: item.taxId,
                    tax_percentage: taxPercent,
                    tax_amount: taxAmount,
                    base_amount: baseAmount,
                    line_total: lineTotal,
                    is_tax_inclusive: item.isTaxInclusive,
                    is_manual_inventory: item.isManualInventory,
                };
            });

            return {
                customerId: customerId,
                items: items,
                totals: getTotalsObject(),
                payment: paymentObj,
                bill_type: billType,
                order_type: orderType
            };
        }


        // Without Discount
        function getTotalsObjectOLD() {
            let subtotal = 0;
            let totalTax = 0;
            cartItems.forEach(item => {
                let taxPercent = getTaxPercentage(item.taxId);
                let itemSubtotal = item.price * item.quantity;
                if (taxPercent > 0) {
                    if (item.isTaxInclusive == 1) {
                        let basePrice = item.price / (1 + taxPercent / 100);
                        let taxAmount = (item.price - basePrice) * item.quantity;
                        subtotal += basePrice * item.quantity;
                        totalTax += taxAmount;
                    } else {
                        subtotal += itemSubtotal;
                        totalTax += itemSubtotal * taxPercent / 100;
                    }
                } else {
                    subtotal += itemSubtotal;
                }
            });
            return {
                subtotal: subtotal,
                tax: totalTax,
                grand_total: subtotal + totalTax
            };
        }

        function getTotalsObject() {

            let subtotal = 0;
            let totalTax = 0;

            cartItems.forEach(item => {

                let taxPercent = getTaxPercentage(item.taxId);
                let itemSubtotal = item.price * item.quantity;

                if (taxPercent > 0) {

                    if (item.isTaxInclusive == 1) {

                        let basePrice = item.price / (1 + taxPercent / 100);
                        let taxAmount = (item.price - basePrice) * item.quantity;

                        subtotal += basePrice * item.quantity;
                        totalTax += taxAmount;

                    } else {

                        subtotal += itemSubtotal;
                        totalTax += itemSubtotal * taxPercent / 100;
                    }

                } else {
                    subtotal += itemSubtotal;
                }

            });

            let discountType = document.getElementById("discountType")?.value;
            let discountValue = parseFloat(document.getElementById("discountValue")?.value || 0);

            let discountAmount = 0;

            if (discountType === "percentage") {
                discountAmount = subtotal * discountValue / 100;
            }

            if (discountType === "fixed") {
                discountAmount = discountValue;
            }

            if (discountAmount > subtotal) {
                discountAmount = subtotal;
            }

            return {
                subtotal: subtotal,
                discount_type: discountType,
                discount_value: discountValue,
                discount_amount: discountAmount,
                tax: totalTax,
                grand_total: (subtotal - discountAmount) + totalTax
            };
        }


        // DRAFT
        // document.querySelector("#saveAsDraft").addEventListener("click", function () {
        //     saveBill("draft");
        // });

        // SAVE
        document.querySelector("#saveAndNew").addEventListener("click", function () {
            // saveBill("final");

            if (cartItems.length === 0) {
                toastr.warning("Cart is empty");
                return;
            }

            // let totals = getTotalsObject();

            // let alreadyPaid = getAlreadyPaidAmount();

            // let remaining = totals.grand_total - alreadyPaid;

            // if (remaining < 0) remaining = 0;

            // $("#totalAmountToPay").text(formatCurrency(remaining));
            // $("#balanceAmount").text(formatCurrency(remaining));

            $("#paymentType").val("");
            console.log('Clieked');
            $('#paymentDetailsModal').modal('show');
        });

        // SAVE AJAX
        function saveBill(type, paymentObj = null) {
            if (cartItems.length === 0) {
                toastr.warning("Cart is empty", "Warning", {
                    timeOut: 1500,
                    extendedTimeOut: 500
                });
                return;
            }
            let payload = buildBillPayload(type, paymentObj);

            let $btnID = '';
            if (type == 'final') {
                $btnID = '#saveAndNew';
            } else {
                $btnID = '#saveAsDraft';
            }

            let $btn = $($btnID);
            $btn.prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '<?= base_url('bills/update-bill/') . $bill->id ?>',
                data: JSON.stringify(payload),
                contentType: 'application/json',
                dataType: 'json',
                success: function (response) {
                    if (response.status === "success") {
                        toastr.success(response.message, "Success", {
                            timeOut: 1500,
                            extendedTimeOut: 500
                        });
                        window.history.back();
                    } else {
                        toastr.warning(response.message || "Failed to save bill", "Warning", {
                            timeOut: 1500,
                            extendedTimeOut: 500
                        });
                    }
                },
                error: function (error) {
                    console.log('Error', error);
                    toastr.error('Oops! Something went wrong!', 'Error', {
                        timeOut: 1500,
                        extendedTimeOut: 500
                    });
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        }


    </script>

    <!-- Final Finish Bill -->
    <script>
        $("#finishBillButton").click(function () {

            let paymentObj = buildPaymentObject();

            if (!selectedPaymentType) {
                toastr.warning("Select payment type");
                return;
            }

            if (paymentObj.payments.length === 0) {
                toastr.warning("Add payment details");
                return;
            }

            if (paymentObj.balance !== 0) {
                toastr.warning("Full amount must be paid");
                return;
            }

            saveBill("final", paymentObj);
        });




        function buildPaymentObject1() {

            let grandTotal = getTotalsObject().grand_total;

            let payments = [];
            let totalPaid = 0;

            if (selectedPaymentType === "full") {

                let mode = $("#fullPaymentMode").val();
                let amount = parseFloat($("#fullPaidAmount").val()) || 0;
                let cashGiven = parseFloat($("#fullCashGiven").val()) || null;

                if (mode && amount > 0) {
                    totalPaid = amount;

                    payments.push({
                        mode: mode,
                        amount: amount,
                        cash_given: cashGiven,
                        change: cashGiven ? cashGiven - amount : 0
                    });
                }
            }

            if (selectedPaymentType === "split") {

                $(".split-row").each(function () {

                    let mode = $(this).find(".split-mode").val();
                    let amount = parseFloat($(this).find(".split-amount").val()) || 0;
                    let cashGiven = parseFloat($(this).find(".split-cash").val()) || null;

                    if (mode && amount > 0) {

                        totalPaid += amount;

                        payments.push({
                            mode: mode,
                            amount: amount,
                            cash_given: cashGiven,
                            change: cashGiven ? cashGiven - amount : 0
                        });
                    }
                });
            }

            return {
                payment_type: selectedPaymentType,
                total_paid: totalPaid,
                balance: grandTotal - totalPaid,
                payments: payments
            };
        }
        function buildPaymentObject() {

            let grandTotal = roundAmount(getTotalsObject().grand_total);

            let payments = [];
            let totalPaid = 0;

            if (selectedPaymentType === "full") {

                let mode = $("#fullPaymentMode").val();
                let amount = roundAmount(parseFloat($("#fullPaidAmount").val()) || 0);
                let cashGiven = parseFloat($("#fullCashGiven").val());

                if (cashGiven !== undefined && cashGiven !== null) {
                    cashGiven = roundAmount(cashGiven);
                }

                if (mode && amount > 0) {

                    totalPaid = amount;

                    payments.push({
                        mode: mode,
                        amount: amount,
                        cash_given: cashGiven || null,
                        change: cashGiven ? roundAmount(cashGiven - amount) : 0
                    });
                }
            }

            if (selectedPaymentType === "split") {

                $(".split-row").each(function () {

                    let mode = $(this).find(".split-mode").val();
                    let amount = roundAmount(parseFloat($(this).find(".split-amount").val()) || 0);
                    let cashGiven = parseFloat($(this).find(".split-cash").val());

                    if (cashGiven !== undefined && cashGiven !== null) {
                        cashGiven = roundAmount(cashGiven);
                    }

                    if (mode && amount > 0) {

                        totalPaid += amount;

                        payments.push({
                            mode: mode,
                            amount: amount,
                            cash_given: cashGiven || null,
                            change: cashGiven ? roundAmount(cashGiven - amount) : 0
                        });
                    }
                });
            }

            totalPaid = roundAmount(totalPaid);

            return {
                payment_type: selectedPaymentType,
                total_paid: totalPaid,
                balance: roundAmount(grandTotal - totalPaid),
                payments: payments
            };
        }


    </script>

    <!-- PAYMENT SCRIPTS -->
    <script>



        $(document).on("click", ".payment-type-btn", function () {

            $(".payment-type-btn").removeClass("active");
            $(this).addClass("active");

            selectedPaymentType = $(this).data("type");

            $("#splitRows").html(""); // 🔥 important reset

            $("#fullPaymentSection").hide();
            $("#splitPaymentSection").hide();

            if (selectedPaymentType === "full") {

                $("#fullPaymentSection").show();

                let total = getTotalsObject().grand_total;
                $("#fullPaidAmount").val(total).focus();
            }

            if (selectedPaymentType === "split") {

                $("#splitPaymentSection").show();
                addSplitRow();
            }

            updatePaymentBalance();
        });



        $("#paymentType").on("change", function () {

            let type = $(this).val();

            $("#fullPaymentSection").hide();
            $("#splitPaymentSection").hide();

            if (type === "full") {

                $("#fullPaymentSection").show();

                let total = getTotalsObject().grand_total;
                $("#fullPaidAmount").val(total);
            }

            if (type === "split") {

                $("#splitPaymentSection").show();
                $("#splitRows").html("");
                addSplitRow();

                $("#addSplitRow").show();
            }

            updatePaymentBalance();
        });



        function addSplitRow() {

            let row = `
                <div class="split-row">

                    <div class="payment-row">

                        <select class="form-select payment-input split-mode">
                            <option value="">Mode</option>
                            <?php foreach ($paymentModes as $mode) { ?>
                                <option value="<?= $mode->id ?>">
                                    <?= ucfirst($mode->name) ?>
                                </option>
                            <?php } ?>
                        </select>

                        <input type="number"
                            class="form-control payment-input split-amount"
                            placeholder="Amount">

                        <input type="number"
                            class="form-control payment-input split-cash d-none"
                            placeholder="Cash Given">

                        <!-- REMOVE BUTTON INLINE -->
                        <button class="btn btn-outline-danger removeSplitRow">
                            ✕
                        </button>

                    </div>

                    <div class="split-change change-text d-none">
                        Change : ₹0.00
                    </div>

                </div>
            `;

            $("#splitRows").append(row);
        }


        $("#addSplitRow").click(addSplitRow);

        $(document).on("click", ".removeSplitRow", function () {
            $(this).closest(".split-row").remove();
            updatePaymentBalance();
        });


        $("#fullPaymentMode").on("change", function () {

            let modeText = $("#fullPaymentMode option:selected").text().toLowerCase();

            if (modeText && modeText.trim().toLowerCase() === "cash") {
                $(".cash-extra").removeClass("d-none");
                $("#fullChangeWrapper").removeClass("d-none");
            } else {
                $(".cash-extra").addClass("d-none");
                $("#fullChangeWrapper").addClass("d-none");
            }
        });

        $("#fullCashGiven").on("input", function () {

            let paid = parseFloat($("#fullPaidAmount").val()) || 0;
            let given = parseFloat($(this).val()) || 0;

            let change = given - paid;

            $("#fullChangeAmount").text(formatCurrency(change > 0 ? change : 0));
        });

        $(document).on("change", ".split-mode", function () {

            let row = $(this).closest(".split-row");
            let mode = $(this).find("option:selected").text().toLowerCase();

            if (mode && mode.trim().toLowerCase() === "cash") {
                row.find(".split-cash").removeClass("d-none");
                row.find(".split-change").removeClass("d-none");
            } else {
                row.find(".split-cash").addClass("d-none");
                row.find(".split-change").addClass("d-none");
            }
        });

        $(document).on("input", ".split-cash", function () {

            let row = $(this).closest(".split-row");

            let amount = parseFloat(row.find(".split-amount").val()) || 0;
            let given = parseFloat($(this).val()) || 0;

            let change = given - amount;

            row.find(".split-change").text("Change : " + formatCurrency(change > 0 ? change : 0));
        });

        function updatePaymentBalance() {

            let grandTotal = getTotalsObject().grand_total;
            let totalPaid = 0;

            if (selectedPaymentType === "full") {
                totalPaid = parseFloat($("#fullPaidAmount").val()) || 0;
            }

            if (selectedPaymentType === "split") {
                $(".split-amount").each(function () {
                    totalPaid += parseFloat($(this).val()) || 0;
                });
            }

            let balance = grandTotal - totalPaid;

            $("#balanceAmount").text(formatCurrency(balance > 0 ? balance : 0));

            if (selectedPaymentType === "split") {

                if (balance <= 0) {
                    $("#addSplitRow").hide();
                } else {
                    $("#addSplitRow").show();
                }
            }

            return balance;
        }

        $('#paymentDetailsModal').on('show.bs.modal', function () {

            $(".payment-type-btn").removeClass("active");

            $("#fullPaymentSection").hide();
            $("#splitPaymentSection").hide();
            $("#splitRows").html("");

            let totals = getTotalsObject();

            $("#totalAmountToPay").text(formatCurrency(totals.grand_total));
            $("#balanceAmount").text(formatCurrency(totals.grand_total));

            selectedPaymentType = null;

            /* 🔥 Load Old Payments */
            loadExistingPayments();
        });



        $(document).on("input", "#fullPaidAmount", updatePaymentBalance);
        $(document).on("input", ".split-amount", updatePaymentBalance);


        function loadExistingPayments() {

            if (!existingPayments || existingPayments.length === 0)
                return;

            let latestPayment = existingPayments[0];

            selectedPaymentType = latestPayment.payment_type;

            /* ===== Toggle Buttons ===== */

            $(".payment-type-btn").removeClass("active");

            $(`.payment-type-btn[data-type="${selectedPaymentType}"]`)
                .addClass("active");

            $("#fullPaymentSection").hide();
            $("#splitPaymentSection").hide();

            /* ===== FULL PAYMENT ===== */

            if (selectedPaymentType === "full") {

                $("#fullPaymentSection").show();

                let pay = latestPayment.items[0] ?? null;

                if (!pay) return;

                $("#fullPaymentMode").val(pay.mode_id);
                $("#fullPaidAmount").val(pay.amount);

                if (pay.cash_given !== null) {

                    $("#fullCashGiven")
                        .removeClass("d-none")
                        .val(pay.cash_given);

                    $("#fullChangeWrapper").removeClass("d-none");

                    $("#fullChangeAmount")
                        .text(formatCurrency(pay.change));
                }
            }

            /* ===== SPLIT PAYMENT ===== */

            if (selectedPaymentType === "split") {

                $("#splitPaymentSection").show();
                $("#splitRows").html("");

                latestPayment.items.forEach(p => {

                    addSplitRow();

                    let row = $("#splitRows .split-row").last();

                    row.find(".split-mode").val(p.mode_id);
                    row.find(".split-amount").val(p.amount);

                    if (p.cash_given !== null) {

                        row.find(".split-cash")
                            .removeClass("d-none")
                            .val(p.cash_given);

                        row.find(".split-change")
                            .removeClass("d-none")
                            .text("Change : " + formatCurrency(p.change));
                    }
                });
            }

            updatePaymentBalance();
        }


    </script>

    <!-- PRINT PDF SCRIPT -->
    <script>
        function openPdfPrint(id) {
            let pdfUrl = `<?= base_url('bills/print-bill/') ?>${id}`;
            window.open(pdfUrl, '_blank');
        }
    </script>

    <!-- CUSTOMER SCRIPTS -->
    <script>
        // DROPDOWN
        $(document).ready(() => {
            $('#customerSelect').select2({
                placeholder: 'Select Customer',
                allowClear: true,
                width: '100%'
            });
        });

        // OPEN MODEL
        $('#addCustomerButton').click(function () {
            $('#customerModelMd').modal('show');
        });

        $('#mobileNumber').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });


        function updateCustomers(customers, newid) {
            storedCustomers = customers;
            let $customerSelect = $('#customerSelect');
            $customerSelect.empty().append('<option value=""></option>');
            customers.forEach(function (cust) {
                let selected = (newid == cust.id) ? 'selected' : '';
                $customerSelect.append(`
                    <option value="${cust.id}" ${selected}>
                        ${cust.name ?? ''} ${cust.mobile_number ?? ''}
                    </option>
                `);
            });
            $customerSelect.trigger('change');
        }

        $('#addCustomerForm').formValidation({
            framework: 'bootstrap',
            fields: {
                name: {
                    validators: {
                        notEmpty: {
                            message: 'This Field is Required'
                        },
                    }
                },
                mobile_number: {
                    validators: {
                        notEmpty: {
                            message: 'This Field is Required'
                        },
                        regexp: {
                            regexp: /^[0-9]{10}$/,
                            message: 'Enter valid 10 digit mobile number'
                        }
                    }
                }
            },
        })
            .on('success.form.fv', function (e) {
                // Prevent form submission
                e.preventDefault();
                var form = document.querySelector('#addCustomerForm');
                var dataForm = new FormData(form);
                $.ajax({
                    type: 'POST',
                    url: '<?= base_url('customers/save-customer') ?>',
                    data: dataForm,
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function (result) {
                        if (result.status === 'error') {
                            toastr.warning(result.message, 'Warning', {
                                timeOut: 1500,
                                extendedTimeOut: 500
                            });
                        } else {
                            toastr.success(result.message, 'Success', {
                                timeOut: 1500,
                                extendedTimeOut: 500
                            });
                            $('#customerModelMd').modal('hide');
                            updateCustomers(result.customers, result.newid);
                            form.reset();
                            $('#addCustomerForm').formValidation('resetForm', true);
                        }
                    },
                    error: function (error) {
                        console.log('Error', error);
                        toastr.error('Oops! Something went wrong!', 'Error', {
                            timeOut: 1500,
                            extendedTimeOut: 500
                        });
                    }
                });
            });
    </script>

    <!-- BACK BUTTON SCRIPT -->
    <script>
        document.addEventListener("mousemove", function (e) {
            let bar = document.getElementById("posBackBar");
            if (e.clientY <= 40) {
                bar.style.top = "0";
            } else {
                bar.style.top = "-60px";
            }
        });
    </script>

    <!-- HELPER SCRIPTS -->
    <script>
        function formatCurrency(value) {
            return "₹" + parseFloat(value).toFixed(2);
        }

        function initPaymentModeSelect2(element) {

            element.select2({
                placeholder: 'Select Payment Mode',
                width: '100%',
                dropdownParent: $('#paymentDetailsModal')
            });
        }
        function roundAmount(value) {
            return Math.round((value + Number.EPSILON) * 100) / 100;
        }
    </script>
</body>

</html>