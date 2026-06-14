<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>Login - <?=get_site_title()?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="Trogon" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?=base_url(get_settings('favicon'))?>">

    <!-- Layout config Js -->
    <script src="<?=base_url()?>assets/app/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="<?=base_url()?>assets/app/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?=base_url()?>assets/app/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?=base_url()?>assets/app/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="<?=base_url()?>assets/app/css/custom.min.css" rel="stylesheet" type="text/css" />

    <style>
        body {
            background-image: url(<?=base_url('assets/app/images/login-bg.jpeg')?>);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .auth-card {
            background: rgb(255, 255, 255);
            margin: 1rem;
            border-radius: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            text-align: center;
            position: relative;
            z-index: 20;
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .auth-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .auth-card img {
            width: 150px;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }

        .auth-card img:hover {
            transform: scale(1.1);
        }

        .auth-card .btn-hover {
            background-color: #006943;
            color: #fff;
            transition: all 0.3s ease;
        }

        .auth-card .btn-hover:hover {
            background-color: #F4F0D3 !important;
            transform: translateY(-2px);
            color: #000;
            transition: all 0.3s ease;
        }

        .auth-card .input-hover {
            transition: all 0.3s ease;
        }

        .auth-card .input-hover:hover {
            border-color: #183267;
            box-shadow: 0 0 5px #1d3f83;
        }

        .auth-card .form-label {
            text-align: left;
            display: block;
            font-weight: bold;
        }

        .auth-card .link-hover {
            color: #183267;
            transition: color 0.3s ease;
        }

        .auth-card .link-hover:hover {
            color: #1d3f83;
        }

        .auth-card .btn-link {
            display: block;
            width: 100%;
            text-align: center;
            padding: 0.5rem 0;
            font-size: 1rem;
            border-radius: 5px;
            margin-top: 0.5rem;
        }

        .auth-card .btn-link-signup {
            border: 1px solid #183267;
            color: #183267;
            background-color: transparent;
            transition: all 0.3s ease;
        }

        .auth-card .btn-link-signup:hover {
            background-color: #183267;
            color: #fff;
            transition: all 0.3s ease;
        }

        footer {
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: #fff;
        }

        footer a {
            color: #fff;
        }
    </style>
</head>

<body>

<div class="bg-overlay"></div>
<div class="auth-card bg-light p-5">
    <div>
        <img style="filter: invert(1);" src="<?=base_url(get_site_logo())?>" alt="Logo">
    </div>
    <h5 class="text-success">Welcome Back!</h5>
    <p class="text-muted mb-2">Login to continue to <?=get_site_title()?></p>
    <div class="p-1 mb-3">
        <?php
        if (!empty($error)){
            alert_danger_dismiss($error);
        }
        ?>
    </div>
    <form action="" method="post" name="login">
        <!--<div class="mb-4">-->
        <!--    <label for="email" class="form-label">Email</label>-->
        <!--    <input type="email" class="form-control input-hover" id="email" name="email" placeholder="Enter email">-->
        <!--</div>-->
        <div class="mb-4">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control input-hover" id="username" name="username" placeholder="Enter username">
        </div>

        <div class="mb-4">
            <label class="form-label" for="password-input">Password</label>
            <div class="position-relative auth-pass-inputgroup mb-3">
                <input type="password" class="form-control pe-5 password-input input-hover" placeholder="Enter password" name="password" id="password-input">
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-hover w-100" type="submit">Log In</button>
            <!--<p class="mt-1"><a href="<?//= base_url('login/students_login')?>" class="text-primary fw-semibold">Student Login</a></p>-->
        </div>
    </form>
</div>

<footer>
    <p class="mb-0">&copy;
        <?=date('Y')?> <strong><?=get_site_title()?></strong> |
        <small>Powered by <a href="https://trogonmedia.com">Trogon Media</a></small>
    </p>
</footer>

<script src="<?=base_url()?>assets/app/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?=base_url()?>assets/app/libs/simplebar/simplebar.min.js"></script>
<script src="<?=base_url()?>assets/app/libs/node-waves/waves.min.js"></script>
<script src="<?=base_url()?>assets/app/libs/feather-icons/feather.min.js"></script>
<script src="<?=base_url()?>assets/app/js/pages/plugins/lord-icon-2.1.0.js"></script>
<script src="<?=base_url()?>assets/app/js/plugins.js"></script>

<!-- particles js -->
<script src="<?=base_url()?>assets/app/libs/particles.js/particles.js"></script>
<!-- particles app js -->
<script src="<?=base_url()?>assets/app/js/pages/particles.app.js"></script>
<!-- password-addon init -->
<script src="<?=base_url()?>assets/app/js/pages/password-addon.init.js"></script>
</body>

</html>
