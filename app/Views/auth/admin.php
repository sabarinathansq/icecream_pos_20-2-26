<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Admin | Login</title>

    <link rel="shortcut icon" href="<?= base_url('public/logo.png') ?>" type="image/x-icon">

    <!-- jquery.vectormap css -->
    <link href="<?= base_url() ?>/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css"
        rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?= base_url() ?>/assets/libs/morris.js/morris.css">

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
    <script src="<?= base_url() ?>/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/bootstrap-select.min.css">
    <script src="<?= base_url() ?>/assets/js/bootstrap-select.min.js"></script>

    <!-- jQuery Validation Plugin -->
    <script src="<?= base_url() ?>/assets/js/jquery.validate.min.js"></script>
    <!-- jQuery Steps Plugin -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/jquery.steps.css">
    <script src="<?= base_url() ?>/assets/js/jquery.steps.min.js"></script>

    <link href="<?= base_url() ?>/assets/css/style.css" id="bootstrap-style" rel="stylesheet" type="text/css" />

    <!-- jquery.vectormap map -->
    <script
        src="<?= base_url() ?>/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script
        src="<?= base_url() ?>/assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-us-merc-en.js"></script>

    <style>
        /* Background Carousel */
        .accountbg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -1;
            overflow: hidden;
        }

        .accountbg .carousel-item img {
            width: 100%;
            height: 100vh;
            object-fit: cover;
        }

        /* Center wrapper */
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 15px;
        }

        /* Login card styling */
        .login-card {
            box-shadow: 0 0 2px #fff, 0 0 10px #fff, 0 0 4px #0ba9ca, 0 0 4px #0ba9ca;
            background-color: rgba(255, 255, 255, 0.92);
            border-radius: 10px;
            padding: 30px 25px;
            width: 100%;
            max-width: 400px;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #555;
        }

        .password-toggle:hover {
            color: #000;
        }

        #password {
            padding-right: 2rem !important;
        }
    </style>


</head>

<body>

    <!-- Background Carousel -->
    <div id="bgCarousel" class="carousel slide carousel-fade accountbg" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= base_url() ?>/assets/images/login/AdobeStock_699766932.jpeg" alt="Slide 1">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url() ?>/assets/images/login/AdobeStock_515865000.jpeg" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url() ?>/assets/images/login/AdobeStock_722909138.jpeg" alt="Slide 3">
            </div>
        </div>
    </div>

    <!-- Centered Login Card -->
    <div class="login-wrapper">
        <div class="card login-card">
            <div class="card-body">
                <p class="text-center fs-4 mb-4"><b>Welcome Back!</b></p>

                <form id="newLoginForm">
                    <div class="form-group mb-3">
                        <label for="mobile_number" class="form-label">Mobile Number</label>
                        <input class="form-control" type="number" name="mobile_number" id="mobile_number"
                            placeholder="Mobile Number">
                    </div>

                    <div class="form-group mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="position-relative">
                            <input class="form-control" type="password" name="password" id="password"
                                placeholder="Password">
                            <span id="togglePassword" class="password-toggle ps-2">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>

                    <div class="form-group text-center mt-4 login-button">
                        <button type="submit" class="btn btn-primary btn-block btn-lg w-100">Log In</button>
                    </div>

                    <!-- <div class="text-center mt-3">
                        <a href="<?= base_url('reset-password?type=1') ?>">Forgot Password?</a>
                    </div> -->
                </form>
            </div>
        </div>
    </div>

    <!-- Password toggle -->
    <script>
        $(document).ready(function () {
            $('#togglePassword').on('click', function () {
                const passwordField = $('#password');
                const icon = $('#toggleIcon');
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('bi-eye-slash').addClass('bi-eye');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('bi-eye').addClass('bi-eye-slash');
                }
            });
        });
    </script>

    <script>

        $('#newLoginForm').formValidation({
            framework: 'bootstrap',
            fields: {
                mobile_number: {
                    validators: {
                        notEmpty: {
                            message: 'Enter Mobile Number '
                        },
                        stringLength: {
                            min: 10,
                            max: 10,
                            message: "Invalid Phone Number!"
                        },
                    }
                },
                password: {
                    validators: {
                        notEmpty: {
                            message: 'Enter Password '
                        },
                        stringLength: {
                            min: 4,
                            message: "Minimum 4 Characters"
                        },
                    }
                },
            }
        })
            .on('success.form.fv', function (e) {
                // Prevent form submission
                e.preventDefault();
                var form = document.querySelector('#newLoginForm');
                var dataForm = new FormData(form);

                console.log('Ajax called!');

                $.ajax({
                    type: 'POST',
                    url: '<?= base_url('check-admin') ?>',
                    data: dataForm,
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status === 'success') {
                            toastr.success(res.message, 'Success');
                            window.location.href = '<?= base_url('admin/dashboard') ?>';
                        } else {
                            toastr.error(res.message, 'Error');
                        }
                    },
                    error: function (err) {
                        console.error(err);
                        toastr.error('Ajax Error!', 'Error');
                    },
                });
            });



    </script>

</body>

</html>