<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unauthorized Access</title>

    <link rel="shortcut icon" href="<?= base_url('public/logo.png') ?>" type="image/x-icon">

    <!-- Bootstrap -->
    <link href="<?= base_url() ?>/assets/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-card {
            max-width: 500px;
            padding: 40px 30px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .error-code {
            font-size: 80px;
            font-weight: 700;
            color: #dc3545;
        }

        .error-title {
            font-size: 26px;
            font-weight: 600;
            margin-top: 10px;
        }

        .error-text {
            color: #6c757d;
            margin-top: 10px;
            font-size: 15px;
        }

        .btn-back {
            margin-top: 25px;
            padding: 10px 25px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div class="error-card">

        <div class="error-code">
            403
        </div>

        <div class="error-title">
            Unauthorized Access
        </div>

        <p class="error-text">
            Sorry, you do not have permission to access this page.
            Please contact your administrator if you believe this is a mistake.
        </p>

    </div>

</body>

</html>