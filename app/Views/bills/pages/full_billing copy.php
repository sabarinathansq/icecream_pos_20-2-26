<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>
        POS | <?= $title ?? 'Dashboard' ?>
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

    <style>
        /* #toolbarContainer {
            display: none !important;
        } */
    </style>

    <style>
        /* ============ ROOT VARIABLES ============ */
        :root {
            --primary-color: #04A2B3;
            --primary-hover: #038f9f;
            --navbar-height: 56px;
            --footer-height: 50px;
            --sidebar-width: 0px;
            --main-gutter: 0px;
            --transition-speed: 0.3s;
        }

        /* ============ GLOBAL STYLES ============ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .btn-primary {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
        }

        .btn-outline-primary {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
        }

        /* Ensure all primary icons are teal */
        .btn-primary i,
        .mobile-cart-btn i {
            color: white !important;
        }

        /* ============ LAYOUT ============ */
        .billing-page-container {
            padding: 12px 4px;
            min-height: 100vh;
        }

        .close-billing-btn {
            color: #dc3545;
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 9999;
            background: white;
            border: 1px solid #ddd;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .close-billing-btn:hover {
            background: #f8f9fa;
            border-color: #dc3545;
            color: #dc3545;
            transform: rotate(90deg);
        }

        .close-billing-btn.hide-on-modal {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }


        /* ============ LEFT SECTION - PRODUCTS ============ */

        .left-section {
            background: #f7f6f6ff;
            min-height: 100vh;
            padding: 1rem 1.5rem;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
            /* Firefox */
        }

        /* WebKit browsers */
        .left-section::-webkit-scrollbar {
            display: none;
        }


        /* Category Styles */
        .category-scroll-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .category-scroll-container {
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .category-scroll-container::-webkit-scrollbar {
            display: none;
        }

        .category-body {
            display: flex;
            gap: 0.5rem;
            padding: 0.25rem 0;
        }

        .category-item {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            background: white;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .category-item:hover {
            background-color: #b9f6ca;
            color: #1b5e20;
        }

        .category-item.active {
            background-color: #81c784;
            color: white;
            box-shadow: 0 2px 6px rgba(129, 199, 132, 0.4);
        }

        .category-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: white;
            border: 1px solid #e0e0e0;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .category-nav.left {
            left: -10px;
        }

        .category-nav.right {
            right: -10px;
        }

        /* reduce horizontal and vertical gaps */
        .products-container[data-view="card-view"] .row {
            row-gap: 0rem;
            column-gap: 0rem;
            margin-left: 0;
            margin-right: 0;
        }

        /* square card: image defines the square; body is inside */
        .product-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.4rem;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0;
            /* ensure no outer margin on the card */
            padding: 0.4rem;
        }

        .product-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        /* make image area square */
        .product-card .card-img-top {
            width: 100%;
            aspect-ratio: 1 / 1;
            /* square */
            object-fit: cover;
            border-radius: 6px;
            background: #f8f9fa;
        }

        .card-img-top {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            background: #f8f9fa;
        }

        /* tighten text spacing */
        .card-body {
            padding: 0.25rem 0 0 0;
            text-align: center;
        }

        .card-title {
            font-size: 0.85rem;
            font-weight: 600;
            margin: 0.15rem 0 0.05rem 0;
        }

        .card-body .small {
            color: #d9534f;
            font-weight: 600;
            font-size: 0.85rem;
            /* CHANGED: Reduced margin above and below the price */
            margin: 0.05rem 0;
        }

        .add-btn {
            width: 100%;
            /* CHANGED: Reduced margin above the button */
            margin-top: 0.2rem;
            background: #b9f6ca;
            padding: 4px 6px;
            color: #1b5e20;
            border: none;
            border-radius: 6px;
            padding: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .add-btn:hover {
            background: #81c784;
            color: white;
            transform: translateY(-1px);
        }








        /* LIST VIEW: 2 items per row on all screens */
        .products-container[data-view="list-view"] .col-6,
        .products-container[data-view="list-view"] .col-md-3,
        .products-container[data-view="list-view"] .col-lg-2 {
            flex: 0 0 50%;
            max-width: 50%;
        }




        /* LIST VIEW: make each product row horizontal */
        .products-container[data-view="list-view"] .product-card {
            display: flex !important;
            flex-direction: row !important;
            align-items: center;
            justify-content: flex-start;
            padding: 0.4rem 0.75rem;
            text-align: left !important;
        }




        /* hide big top image in list view */
        .products-container[data-view="list-view"] .card-img-top {
            display: none !important;
        }

        /* middle: name + price */
        .products-container[data-view="list-view"] .card-body {
            flex: 1 1 auto;
            flex-direction: row;
            gap: 1.5rem;
            padding: 0;
            margin: 0;
            text-align: left !important;
        }

        .products-container[data-view="list-view"] .card-title {
            margin: 0;
        }

        .products-container[data-view="list-view"] .card-body .small {
            margin: 0;
            color: #d9534f;
            font-weight: 600;
        }

        /* right: Add button */
        .products-container[data-view="list-view"] .add-btn {
            flex: 0 0 auto;
            margin-left: auto;
            margin-top: 0;
            width: auto;
            padding: 3px 8px;
            font-size: 0.75rem;
        }









        /* ============ RESPONSIVE ============ */
        @media (max-width: 767px) {


            .right-section {
                display: none;
            }

            .mobile-cart-btn {
                display: flex;
            }

            .left-section {

                padding: 0;
            }


            .products-container[data-view="card-view"] .row {

                margin-left: 0;
                margin-right: 0;
            }

            .billing-btns {
                flex-direction: column;
            }

            .billing-btns button {
                width: 100%;
            }

        }

        /* ============ RIGHT SECTION - CART ============ */
        .right-section {
            background: white;
            padding: 1rem;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .order-options .btn-group {
            gap: 0.75rem;
        }

        .order-options .btn {
            flex: 1;
            padding: 0.6rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* Order Details */
        .order-details {
            background: #f9fafb;
            border-radius: 8px;
            padding: 1rem;
            flex: 1;
            overflow-y: auto;
            max-height: 350px;
            min-height: 200px;
        }

        /* Custom Scrollbar */
        .order-details::-webkit-scrollbar {
            width: 8px;
        }

        .order-details::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .order-details::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .order-details::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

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

        .item-info {
            flex: 1;
            min-width: 0;
        }

        .item-name {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .item-price {
            color: #d9534f;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .qty-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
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

        .qty-display {
            min-width: 24px;
            text-align: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .remove-btn {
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

        /* Billing Section */
        .billing-section {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
        }

        .billing-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .billing-label {
            min-width: 80px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .billing-input {
            flex: 1;
        }

        .billing-btns {
            display: flex;
            flex-direction: row;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .billing-btns button {
            flex: 1;
            padding: 0.6rem;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Print Button */
        .billing-btns .btn-print {
            background: white;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .billing-btns .btn-print:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Save as Draft  */
        .billing-btns .btn-draft {
            background: white;
            color: #6c757d;
            border: 2px solid #6c757d;
        }

        .billing-btns .btn-draft:hover {
            background: #6c757d;
            color: white;
            border-color: #6c757d;
        }

        /* Save & New  */
        .billing-btns .btn-save-new {
            background: white;
            color: #28a745;
            border: 2px solid #28a745;
        }

        .billing-btns .btn-save-new:hover {
            background: #28a745;
            color: white;
            border-color: #28a745;
        }

        /* ============ MOBILE CART BUTTON ============ */
        .mobile-cart-btn {
            position: fixed;
            right: 16px;
            bottom: 16px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            border: none;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            cursor: pointer;
        }

        .mobile-cart-btn i {
            font-size: 24px;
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

        /* ============ RESPONSIVE ============ */

        /* Tablet View (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991px) {

            /* Hide cart sidebar and show floating button like mobile */
            .right-section {
                display: none;
            }

            .mobile-cart-btn {
                display: flex;
            }

            /* Make left section full width */
            .left-section {
                flex: 0 0 100%;
                max-width: 100%;
            }

            /* 4 items per row in tablet */
            .products-container[data-view="card-view"] .col-6,
            .products-container[data-view="card-view"] .col-md-3,
            .products-container[data-view="card-view"] .col-lg-2 {
                flex: 0 0 25%;
                max-width: 25%;
            }

            /* Increase card size for tablet */
            .product-card {
                padding: 0.6rem;
            }

            .card-img-top {
                height: 120px;
            }

            .card-title {
                font-size: 0.95rem;
                margin: 0.25rem 0 0.1rem 0;
            }

            .card-body .small {
                font-size: 0.95rem;
                margin: 0.1rem 0;
            }

            .add-btn {
                margin-top: 0.3rem;
                padding: 8px;
                font-size: 0.9rem;
            }

            /* List view adjustments for tablet */
            .products-container[data-view="list-view"] .col-6,
            .products-container[data-view="list-view"] .col-md-3,
            .products-container[data-view="list-view"] .col-lg-2 {
                flex: 0 0 50%;
                max-width: 50%;
            }

            .products-container[data-view="list-view"] .product-card {
                padding: 0.6rem 1rem;
            }

            .products-container[data-view="list-view"] .card-title {
                font-size: 0.95rem;
            }

            .products-container[data-view="list-view"] .add-btn {
                padding: 6px 12px;
                font-size: 0.85rem;
            }

            /* Category styling for tablet */
            .category-item {
                padding: 8px 16px;
                font-size: 0.9rem;
            }

            /* Left section padding */
            .left-section {
                padding: 1rem 1.25rem;
            }

            /* Modal adjustments for tablet */
            .modal-body {
                padding: 1rem;
            }

            .modal-body .right-section {
                display: flex;
                height: auto;
                min-height: calc(100vh - 60px);
                border: none;
                border-radius: 0;
                overflow: visible;
                width: 100%;
                max-width: 100%;
            }

            .modal-body .order-details {
                max-height: none;
                min-height: 100px;
                flex: 0 1 auto;
                overflow-y: auto;
                margin-bottom: 1rem;
            }

            .modal-body .billing-section {
                flex-shrink: 0;
                position: relative;
                bottom: 0;
            }

            .billing-btns {
                flex-direction: column;
            }

            .billing-btns button {
                width: 100%;
            }
        }

        /* Mobile View (below 768px) */
        @media (max-width: 767px) {
            .right-section {
                display: none !important;
            }

            .mobile-cart-btn {
                display: flex !important;
            }

            /* Make left section full width */
            .left-section {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                padding: 0.5rem;
            }

            .products-container[data-view="card-view"] .row {
                margin-left: 0;
                margin-right: 0;
            }

            .billing-btns {
                flex-direction: column;
            }

            .billing-btns button {
                width: 100%;
            }

            /* CRITICAL: Modal adjustments for mobile */
            .modal-body {
                padding: 1rem !important;
            }

            .modal-body .right-section {
                display: flex !important;
                flex-direction: column;
                height: auto;
                min-height: calc(100vh - 60px);
                border: 1px solid #e9ecef !important;
                border-radius: 8px;
                overflow: visible;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 1rem !important;
            }

            .modal-body .order-details {
                max-height: none;
                min-height: 100px;
                flex: 0 1 auto;
                overflow-y: auto;
                margin-bottom: 1rem;
            }

            .modal-body .billing-section {
                flex-shrink: 0;
                position: relative;
                bottom: 0;
                width: 100%;
            }
        }

        /* ============ UTILITIES ============ */
        .d-none {
            display: none !important;
        }

        hr {
            margin: 1rem 0;
            opacity: 0.25;
        }
    </style>
</head>


<body>
    <a href="billing.php" class="btn btn-sm close-billing-btn" id="closeBillingBtn"
        onclick="window.history.back(); return false;">
        <i class="ri-close-line"></i>
    </a>


    <div class="container-fluid px-2 px-md-0">
        <div class="billing-page-container">
            <div class="row">
                <!-- LEFT SECTION - Products -->
                <div class="col-lg-8 col-md-7 col-12 left-section">
                    <!-- Categories -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Choose Category</h5>
                        <span class="text-muted small">76 categories</span>
                    </div>

                    <div class="category-scroll-wrapper">
                        <button class="category-nav left" aria-label="Scroll left">
                            <i class="ri-arrow-left-s-line"></i>
                        </button>
                        <div class="category-scroll-container">
                            <div class="category-body">
                                <div class="category-item active">All Menu</div>
                                <div class="category-item">Vanilla</div>
                                <div class="category-item">Butterscotch</div>
                                <div class="category-item">Chocolate</div>
                                <div class="category-item">Strawberry</div>
                                <div class="category-item">Pineapple</div>
                                <div class="category-item">Kulfi</div>
                                <div class="category-item">Cones</div>
                                <div class="category-item">Coffee</div>
                            </div>
                        </div>
                        <button class="category-nav right" aria-label="Scroll right">
                            <i class="ri-arrow-right-s-line"></i>
                        </button>
                    </div>

                    <!-- Products -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <h5 class="fw-bold mb-0">Products</h5>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary active" id="cardViewBtn">
                                    <i class="ri-layout-grid-line"></i>
                                </button>
                                <button class="btn btn-outline-primary" id="listViewBtn">
                                    <i class="ri-list-check"></i>
                                </button>
                            </div>
                        </div>
                        <span class="text-muted small">445 items</span>
                    </div>


                    <div class="products-container" data-view="card-view">
                        <div class="row g-1">
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://images.pexels.com/photos/1362534/pexels-photo-1362534.jpeg"
                                        class="card-img-top" alt="Strawberry">

                                    <div class="card-body">
                                        <h6 class="card-title">Strawberry</h6>
                                        <p class="small">₹100</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://images.pexels.com/photos/3631/summer-dessert-sweet-ice-cream.jpg"
                                        class="card-img-top" alt="Vanilla">

                                    <div class="card-body">
                                        <h6 class="card-title">Vanilla</h6>
                                        <p class="small">₹120</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://images.pexels.com/photos/1362534/pexels-photo-1362534.jpeg"
                                        class="card-img-top" alt="Chocolate">

                                    <div class="card-body">
                                        <h6 class="card-title">Chocolate</h6>
                                        <p class="small">₹110</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://images.pexels.com/photos/3631/summer-dessert-sweet-ice-cream.jpg"
                                        class="card-img-top" alt="Butterscotch">

                                    <div class="card-body">
                                        <h6 class="card-title">Butterscotch</h6>
                                        <p class="small">₹115</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://media.gettyimages.com/id/1780466980/photo/close-up-of-fruit-in-plate-on-table.jpg?s=612x612&w=0&k=20&c=UvMyY4BDMoTGmfbixbaJF0IZ4lDdnyedqwgWWGJhI9o="
                                        class="card-img-top" alt="Product" />

                                    <div class="card-body">
                                        <h6 class="card-title">Mango</h6>
                                        <p class="small">₹85</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://media.gettyimages.com/id/1271786311/photo/summer-dessert-with-ice-cream-blueberries-raspberries-and-bilberries.jpg?s=612x612&w=0&k=20&c=Ock5C-i8TxNyd2ke3pEGbwrC5kzZ0o05gm-O5m8ioUc="
                                        class="card-img-top" alt="Product" />

                                    <div class="card-body">
                                        <h6 class="card-title">Black Currant</h6>
                                        <p class="small">₹110</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://media.gettyimages.com/id/165206308/photo/ice-cream.jpg?s=612x612&w=0&k=20&c=T34LOeNXw11AX8r_bKf4hstIv9T85HXUtM9_VocZldg="
                                        class="card-img-top" alt="Product" />

                                    <div class="card-body">
                                        <h6 class="card-title">Tender Coconut</h6>
                                        <p class="small">₹95</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://media.gettyimages.com/id/936933510/photo/pistachio-ice-cream-in-a-green-bowl.jpg?s=612x612&w=0&k=20&c=qBeDztCoEcAlUYPF4-yZx7Ied9S7l-ay9ijoM1YNyLE="
                                        class="card-img-top" alt="Product" />

                                    <div class="card-body">
                                        <h6 class="card-title">Pistachio</h6>
                                        <p class="small">₹120</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://media.gettyimages.com/id/690594312/photo/homemade-blueberry-ice-cream.jpg?s=612x612&w=0&k=20&c=HGrwPfdsFPqBO94zzREoS7Y-garXK2bqab6ZpEZAhjo="
                                        class="card-img-top" alt="Product" />

                                    <div class="card-body">
                                        <h6 class="card-title">Blueberry</h6>
                                        <p class="small">₹130</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://media.gettyimages.com/id/980042330/photo/ice-cream-cookie-sandwich.jpg?s=612x612&w=0&k=20&c=HXLfk_XgGvXa7kgUivQndfm7nIIEXHbCS7kjctpVOtA="
                                        class="card-img-top" alt="Product" />

                                    <div class="card-body">
                                        <h6 class="card-title">Cookies & Cream</h6>
                                        <p class="small">₹120</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://media.gettyimages.com/id/185234374/photo/caramel-sundae.jpg?s=612x612&w=0&k=20&c=-EMocSH_pFt3uxON39MR_hkMepLI_yRHZAQsCSCKBl0="
                                        class="card-img-top" alt="Product" />

                                    <div class="card-body">
                                        <h6 class="card-title">Caramel</h6>
                                        <p class="small">₹110</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-2">
                                <div class="card product-card">
                                    <img src="https://media.gettyimages.com/id/85642364/photo/ice-cream-and-chocolate-sandwich-cookies.jpg?s=612x612&w=0&k=20&c=RuzVKG5GBw3_M6u8DtKI0A6ATH3eAcg0mucI56FofdQ="
                                        class="card-img-top" alt="Product" />
                                    <div class="card-body">
                                        <h6 class="card-title">Oreo</h6>
                                        <p class="small">₹140</p>
                                    </div>
                                    <button class="add-btn">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- RIGHT SECTION - Cart & Billing -->
                <div class="col-lg-4 col-md-5 col-12 right-section">
                    <!-- Order Type -->
                    <section class="order-options">
                        <div class="btn-group w-100" style="gap: 0.75rem;">
                            <button class="btn btn-primary" data-order="dine-in">Dine In</button>
                            <button class="btn btn-outline-primary" data-order="takeaway">Take Away</button>
                        </div>
                    </section>

                    <!-- Order Details -->
                    <section class="order-details">
                        <h6 class="fw-bold mb-3">Selected Items</h6>
                        <ul class="list-unstyled mb-0" id="orderList">
                            <!-- Items will be added here dynamically -->
                        </ul>
                    </section>

                    <!-- Billing -->
                    <section class="billing-section">
                        <form class="billing-contacts">
                            <div class="billing-row">
                                <label class="billing-label">Email</label>
                                <input type="email" class="form-control form-control-sm billing-input" id="billingEmail"
                                    placeholder="email@example.com">
                            </div>
                            <div class="billing-row">
                                <label class="billing-label">Mobile</label>
                                <input type="tel" class="form-control form-control-sm billing-input" id="billingMobile"
                                    placeholder="+91 98765 43210">
                            </div>
                        </form>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span id="subtotalAmount">₹0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (10%)</span>
                            <span id="taxAmount">₹0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold mb-3">
                            <span>Total</span>
                            <span id="totalAmount">₹0</span>
                        </div>

                        <div class="billing-btns">
                            <button type="button" class="btn btn-print">Print</button>
                            <button type="button" class="btn btn-draft">Save as Draft</button>
                            <button type="button" class="btn btn-save-new">Save & New</button>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>


    <!-- Mobile Cart Button -->
    <button class="mobile-cart-btn" id="mobileCartBtn">
        <i class="ri-shopping-cart-line"></i>
        <span class="cart-badge d-none" id="cartBadge">0</span>
    </button>

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Your Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0" id="modalBody">
                    <!-- Right section will be moved here on mobile -->
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ============ UTILITY FUNCTIONS ============
        function parsePrice(text) {
            return parseFloat(String(text).replace(/[^0-9.]/g, '')) || 0;
        }

        function formatCurrency(amount) {
            return '₹' + Math.round(amount).toLocaleString('en-IN');
        }

        // ============ CART FUNCTIONALITY ============
        let cartItems = [];

        function updateCartBadge() {
            const badge = document.getElementById('cartBadge');
            const count = cartItems.length;
            badge.textContent = count;
            badge.classList.toggle('d-none', count === 0);
        }

        function calculateTotals() {
            const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = Math.round(subtotal * 0.1);
            const total = subtotal + tax;

            document.getElementById('subtotalAmount').textContent = formatCurrency(subtotal);
            document.getElementById('taxAmount').textContent = formatCurrency(tax);
            document.getElementById('totalAmount').textContent = formatCurrency(total);
        }

        function renderCart() {
            const orderList = document.getElementById('orderList');
            orderList.innerHTML = '';

            if (cartItems.length === 0) {
                orderList.innerHTML = '<li class="text-center text-muted py-4">No items added yet</li>';
                calculateTotals();
                updateCartBadge();
                return;
            }

            cartItems.forEach((item, index) => {
                const li = document.createElement('li');
                li.className = 'order-item';
                li.innerHTML = `
                    <div class="item-info">
                        <div class="item-name">${item.name}</div>
                        <div class="item-price">${formatCurrency(item.price)}</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="remove-btn" data-index="${index}">
                            <svg class="trash-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor">
                                <path d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"/>
                            </svg>
                        </button>
                        <div class="qty-controls">
                            <button class="qty-btn qty-decrease" data-index="${index}">
                                <i class="ri-subtract-line"></i>
                            </button>
                            <span class="qty-display">${item.quantity}</span>
                            <button class="qty-btn qty-increase" data-index="${index}">
                                <i class="ri-add-line"></i>
                            </button>
                        </div>
                    </div>
                `;
                orderList.appendChild(li);
            });

            calculateTotals();
            updateCartBadge();
        }

        // ============ EVENT HANDLERS ============
        // Add to Cart
        document.addEventListener('click', (e) => {
            if (e.target.closest('.add-btn')) {
                const card = e.target.closest('.product-card');
                const name = card.querySelector('.card-title').textContent;
                const price = parsePrice(card.querySelector('.small').textContent);

                const existingItem = cartItems.find(item => item.name === name);
                if (existingItem) {
                    existingItem.quantity++;
                } else {
                    cartItems.push({ name, price, quantity: 1 });
                }
                renderCart();
            }

            // Quantity Controls
            if (e.target.closest('.qty-increase')) {
                const index = parseInt(e.target.closest('.qty-increase').dataset.index);
                cartItems[index].quantity++;
                renderCart();
            }

            if (e.target.closest('.qty-decrease')) {
                const index = parseInt(e.target.closest('.qty-decrease').dataset.index);
                if (cartItems[index].quantity > 1) {
                    cartItems[index].quantity--;
                } else {
                    cartItems.splice(index, 1);
                }
                renderCart();
            }

            // Remove Item
            if (e.target.closest('.remove-btn')) {
                const index = parseInt(e.target.closest('.remove-btn').dataset.index);
                cartItems.splice(index, 1);
                renderCart();
            }

            // Order Type Toggle
            if (e.target.closest('.order-options .btn')) {
                const btn = e.target.closest('.btn');
                const group = btn.closest('.order-options');
                group.querySelectorAll('.btn').forEach(b => {
                    b.classList.remove('btn-primary');
                    b.classList.add('btn-outline-primary');
                });
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-primary');
            }
        });
        // ============ MOBILE MODAL ============
        const mobileCartBtn = document.getElementById('mobileCartBtn');
        const cartModalElement = document.getElementById('cartModal');
        const cartModal = new bootstrap.Modal(cartModalElement);
        const modalBody = document.getElementById('modalBody');
        const rightSection = document.querySelector('.right-section');
        const closeBillingBtn = document.getElementById('closeBillingBtn');

        // When opening modal - hide close button
        mobileCartBtn.addEventListener('click', () => {
            modalBody.appendChild(rightSection);
            cartModal.show();
            if (closeBillingBtn) {
                closeBillingBtn.classList.add('hide-on-modal');
            }
        });

        // When closing modal - show close button
        cartModalElement.addEventListener('hide.bs.modal', () => {
            if (closeBillingBtn) {
                closeBillingBtn.classList.remove('hide-on-modal');
                closeBillingBtn.style.display = 'flex';
            }
        });

        cartModalElement.addEventListener('hidden.bs.modal', () => {
            document.querySelector('.col-lg-4').appendChild(rightSection);
            if (closeBillingBtn) {
                closeBillingBtn.classList.remove('hide-on-modal');
                closeBillingBtn.style.display = 'flex';
            }
        });

        // Backup: also listen to close button click
        const modalCloseBtn = document.querySelector('#cartModal .btn-close');
        if (modalCloseBtn) {
            modalCloseBtn.addEventListener('click', () => {
                setTimeout(() => {
                    if (closeBillingBtn) {
                        closeBillingBtn.classList.remove('hide-on-modal');
                        closeBillingBtn.style.display = 'flex';
                    }
                }, 500);
            });
        }


        // ============ VIEW TOGGLE ============
        document.getElementById('cardViewBtn').addEventListener('click', () => {
            document.querySelector('.products-container').setAttribute('data-view', 'card-view');
            document.getElementById('cardViewBtn').classList.add('active', 'btn-primary');
            document.getElementById('cardViewBtn').classList.remove('btn-outline-primary');
            document.getElementById('listViewBtn').classList.remove('active', 'btn-primary');
            document.getElementById('listViewBtn').classList.add('btn-outline-primary');
        });

        document.getElementById('listViewBtn').addEventListener('click', () => {
            document.querySelector('.products-container').setAttribute('data-view', 'list-view');
            document.getElementById('listViewBtn').classList.add('active', 'btn-primary');
            document.getElementById('listViewBtn').classList.remove('btn-outline-primary');
            document.getElementById('cardViewBtn').classList.remove('active', 'btn-primary');
            document.getElementById('cardViewBtn').classList.add('btn-outline-primary');
        });

        // ============ CATEGORY TOGGLE ============
        document.querySelectorAll('.category-item').forEach(item => {
            item.addEventListener('click', () => {
                document.querySelectorAll('.category-item').forEach(i => i.classList.remove('active'));
                item.classList.add('active');
            });
        });

        // ============ CATEGORY SCROLL ============
        const scrollContainer = document.querySelector('.category-scroll-container');
        const navLeft = document.querySelector('.category-nav.left');
        const navRight = document.querySelector('.category-nav.right');

        function updateNavVisibility() {
            const maxScroll = scrollContainer.scrollWidth - scrollContainer.clientWidth;
            navLeft.style.display = scrollContainer.scrollLeft > 5 ? 'flex' : 'none';
            navRight.style.display = scrollContainer.scrollLeft < maxScroll - 5 ? 'flex' : 'none';
        }

        navLeft.addEventListener('click', () => {
            scrollContainer.scrollBy({ left: -200, behavior: 'smooth' });
        });

        navRight.addEventListener('click', () => {
            scrollContainer.scrollBy({ left: 200, behavior: 'smooth' });
        });

        scrollContainer.addEventListener('scroll', updateNavVisibility);
        window.addEventListener('resize', updateNavVisibility);
        setTimeout(updateNavVisibility, 100);

        // ============ INITIALIZE ============
        renderCart();


    </script>
</body>

</html>