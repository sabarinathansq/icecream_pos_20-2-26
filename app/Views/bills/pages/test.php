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
        body,
        html {
            height: 100%;
            overflow-x: hidden;
        }

        /* Layout */
        .left-section {
            background: #f7f6f6;
            min-height: 100vh;
            padding: 1rem;
            overflow-y: auto;
        }

        .right-section {
            background: white;
            border-left: 1px solid #eee;
            padding: 1rem;
            display: flex;
            flex-direction: column;
        }

        /* Menu */
        .pos-menu-row {
            display: flex;
            gap: 8px;
            overflow-x: auto;
        }

        .pos-menu-btn {
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            background: white;
            font-weight: 600;
        }

        .pos-menu-btn.active {
            background: #04A2B3;
            color: white;
        }

        /* Category */
        .pos-category-group {
            display: flex;
            gap: 6px;
            overflow-x: auto;
        }

        .pos-category-btn {
            border: 1px solid #ddd;
            background: white;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
        }

        .pos-category-btn.active {
            background: #81c784;
            color: white;
        }

        /* Products */
        .products-container[data-view="card-view"] .row {
            margin: 0;
        }

        .product-card {
            border: 1px solid #e6e6e6;
            border-radius: 10px;
            background: white;
            padding: 8px;
            transition: 0.2s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .card-img-top {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 6px;
        }

        .product-name {
            font-size: 13px;
            font-weight: 600;
        }

        .product-price {
            font-size: 13px;
            color: #d9534f;
            font-weight: 600;
        }

        .add-btn {
            width: 100%;
            margin-top: 6px;
            background: #b9f6ca;
            border: none;
            border-radius: 6px;
            padding: 5px;
        }

        /* Cart */
        .order-details {
            flex: 1;
            overflow-y: auto;
        }

        .order-item {
            border: 1px solid #eee;
            border-radius: 6px;
            padding: 8px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Mobile */
        .mobile-cart-btn {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #04A2B3;
            color: white;
            border: none;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        @media(max-width:991px) {
            .right-section {
                display: none;
            }

            .mobile-cart-btn {
                display: flex;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <!-- LEFT -->
            <div class="col-lg-8 left-section">

                <!-- MENU -->
                <div class="pos-menu-row">
                    <?php foreach ($menuProducts as $i => $menuData): ?>
                        <button class="pos-menu-btn <?= $i == 0 ? 'active' : '' ?>"
                            data-menu="<?= $menuData['menu']['id'] ?>">
                            <?= ucfirst($menuData['menu']['name']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- CATEGORY -->
                <?php foreach ($menuProducts as $i => $menuData): ?>
                    <div class="pos-category-group <?= $i == 0 ? '' : 'd-none' ?>" id="menu-<?= $menuData['menu']['id'] ?>">
                        <?php foreach ($menuData['categories'] as $cIndex => $catData): ?>
                            <button class="pos-category-btn <?= ($i == 0 && $cIndex == 0) ? 'active' : '' ?>"
                                data-category="<?= $catData['category']['id'] ?>">
                                <?= ucfirst($catData['category']['name']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <!-- PRODUCTS -->
                <div class="products-container" data-view="card-view">

                    <?php foreach ($menuProducts as $mIndex => $menuData): ?>
                        <?php foreach ($menuData['categories'] as $cIndex => $catData): ?>

                            <div class="product-group <?= ($mIndex == 0 && $cIndex == 0) ? '' : 'd-none' ?>"
                                id="category-<?= $catData['category']['id'] ?>">

                                <div class="row g-2">

                                    <?php foreach ($catData['products'] as $product): ?>

                                        <div class="col-6 col-md-3 col-lg-2">

                                            <div class="product-card" data-product="<?= $product['id'] ?>"
                                                data-name="<?= esc($product['name']) ?>"
                                                data-price="<?= $product['selling_price'] ?>">

                                                <img src="<?= !empty($product['image_file']) ? base_url($product['image_file']) : base_url($defaultImage) ?>"
                                                    class="card-img-top">

                                                <div class="text-center mt-2">
                                                    <div class="product-name"><?= $product['name'] ?></div>
                                                    <div class="product-price">
                                                        ₹<?= number_format($product['selling_price'], 2) ?>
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

            <!-- RIGHT CART -->
            <div class="col-lg-4 right-section">

                <h5>Selected Items</h5>

                <ul id="orderList" class="list-unstyled"></ul>

                <hr>

                <div class="d-flex justify-content-between">
                    <span>Subtotal</span>
                    <span id="subtotalAmount">₹0</span>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Tax 10%</span>
                    <span id="taxAmount">₹0</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span id="totalAmount">₹0</span>
                </div>

            </div>

        </div>
    </div>

    <!-- MOBILE BUTTON -->
    <button class="mobile-cart-btn" id="mobileCartBtn">
        🛒
    </button>

    <!-- MOBILE MODAL -->
    <div class="modal fade" id="cartModal">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">

                <div class="modal-header">
                    <h5>Cart</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="modalBody"></div>

            </div>
        </div>
    </div>

    <script>

        /* MENU */
        $(document).on("click", ".pos-menu-btn", function () {

            let id = $(this).data("menu");

            $(".pos-menu-btn").removeClass("active");
            $(this).addClass("active");

            $(".pos-category-group").addClass("d-none");
            $("#menu-" + id).removeClass("d-none").find(".pos-category-btn").first().click();

        });

        /* CATEGORY */
        $(document).on("click", ".pos-category-btn", function () {

            let id = $(this).data("category");

            $(".pos-category-btn").removeClass("active");
            $(this).addClass("active");

            $(".product-group").addClass("d-none");
            $("#category-" + id).removeClass("d-none");

        });

        /* CART */
        let cartItems = [];

        function renderCart() {

            let list = $("#orderList");
            list.empty();

            let subtotal = 0;

            cartItems.forEach((item, i) => {

                subtotal += item.price * item.qty;

                list.append(`
<li class="order-item">
<div>${item.name} x ${item.qty}</div>
<div>
<button class="increase btn btn-sm btn-light" data-index="${i}">+</button>
<button class="decrease btn btn-sm btn-light" data-index="${i}">-</button>
</div>
</li>
`);

            });

            let tax = subtotal * 0.1;
            let total = subtotal + tax;

            $("#subtotalAmount").text("₹" + subtotal);
            $("#taxAmount").text("₹" + tax);
            $("#totalAmount").text("₹" + total);

        }

        /* ADD */
        $(document).on("click", ".add-btn", function () {

            let card = $(this).closest(".product-card");

            let id = card.data("product");
            let name = card.data("name");
            let price = parseFloat(card.data("price"));

            let exist = cartItems.find(x => x.id == id);

            if (exist) exist.qty++;
            else cartItems.push({ id, name, price, qty: 1 });

            renderCart();

        });

        /* QTY */
        $(document).on("click", ".increase", function () {

            cartItems[$(this).data("index")].qty++;
            renderCart();

        });

        $(document).on("click", ".decrease", function () {

            let i = $(this).data("index");

            if (cartItems[i].qty > 1) cartItems[i].qty--;
            else cartItems.splice(i, 1);

            renderCart();

        });

        /* MOBILE CART */
        $("#mobileCartBtn").click(function () {

            $("#modalBody").append($(".right-section"));

            let modal = new bootstrap.Modal(document.getElementById("cartModal"));
            modal.show();

        });

        document.getElementById('cartModal').addEventListener('hidden.bs.modal', function () {
            $(".row").append($(".right-section"));
        });

        renderCart();

    </script>

</body>

</html>

<div class="border-top"></div>

<table>
    <tr>
        <td>Sub Total</td>
        <td class="right">' . number_format($subTotal, 2) . '</td>
    </tr>

    <tr>
        <td>Tax</td>
        <td class="right">' . number_format($totalTax, 2) . '</td>
    </tr>

    <tr>
        <td><strong>Net Amount</strong></td>
        <td class="right"><strong>' . number_format($grandTotal, 2) . '</strong></td>
    </tr>
</table>

<div class="border-top"></div>

Total Qty : ' . $totalQty . '

<div class="border-top"></div>

Pay Mode : ' . ucfirst($bill->payment_mode ?? 'Cash') . '<br>
Received : ' . number_format($bill->received_amount ?? $grandTotal, 2) . '<br>
Balance : ' . number_format(($bill->received_amount ?? $grandTotal) - $grandTotal, 2) . '

<div class="border-top"></div>

<div class="center">
    Thank You! Visit Again
</div>