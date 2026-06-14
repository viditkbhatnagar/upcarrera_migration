<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>Sign In - <?=get_site_title()?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="<?=get_site_title()?>" name="description" />
    <meta content="<?=get_site_title()?>" name="author" />
    <link rel="shortcut icon" href="<?=base_url(get_settings('favicon'))?>">

    <script src="<?=base_url()?>assets/user/js/layout.js"></script>
    <link href="<?=base_url()?>assets/user/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?=base_url()?>assets/user/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?=base_url()?>assets/user/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="<?=base_url()?>assets/user/css/custom.min.css" rel="stylesheet" type="text/css" />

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
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            position: relative;
            z-index: 20;
        }

        .auth-card .btn-hover {
            background-color: #ff0016;
            color: #fff;
            transition: all 0.3s ease;
        }

        .auth-card .btn-hover:hover {
            background-color: #a90210 !important;
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .auth-card .input-hover {
            transition: all 0.3s ease;
        }

        .auth-card .input-hover:hover {
            border-color: #ff0016;
            box-shadow: 0 0 5px #ff0015a6;
        }

        .auth-card .form-label {
            text-align: left;
            display: block;
            font-weight: bold;
        }

        .auth-card .link-hover {
            color: #ff0016;
            transition: color 0.3s ease;
        }

        .auth-card .link-hover:hover {
            color: #a90210;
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
            border: 1px solid #ff0016;
            color: #ff0016;
            background-color: transparent;
            transition: all 0.3s ease;
        }

        .auth-card .btn-link-signup:hover {
            background-color: #ff0016;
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
    <div class="auth-card rounded-4">
        <div>
            <img src="<?=base_url(get_site_logo())?>" alt="Logo" style="width: 80px; margin-bottom: 1rem;">
        </div>
        <h5 class="text-primary">Welcome Back!</h5>
        <p class="text-muted mb-3">Login to continue to <?=get_site_title()?></p>
        <div class="p-1 mb-3">
            <?php
            if (!empty($error)){
                alert_danger_dismiss($error);
            }
            ?>
        </div>
    
        <form action="" method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control my-2 input-hover" name="username" placeholder="Username" />
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" class="form-control input-hover" name="password" placeholder="Password" />
            </div>
            
            <button type="submit" class="btn btn-hover btn-link text-white w-100 mb-3">Sign In</button>
    
            <div class="d-flex justify-content-center align-items-center mb-1">
                <!--<div>-->
                <!--    <a href="<?//= base_url('forgot-password')?>" class="link-hover">Forgot Password?</a>-->
                <!--</div>-->
                <div>
                    <a href="<?= base_url('login/index')?>" class="text-primary fw-semibold">Admin Login</a>
                </div>
            </div>
    
        </form>
    
    </div>
    
    <footer>
        <p class="mb-0">&copy;
            <?=date('Y')?> <strong><?=get_site_title()?></strong> |
            <small>Powered by <a href="https://trogonmedia.com">Trogon Media</a></small>
        </p>
    </footer>


    <script src="<?=base_url()?>assets/user/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?=base_url()?>assets/user/libs/simplebar/simplebar.min.js"></script>
    <script src="<?=base_url()?>assets/user/libs/node-waves/waves.min.js"></script>
    <script src="<?=base_url()?>assets/user/libs/feather-icons/feather.min.js"></script>
    <script src="<?=base_url()?>assets/user/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="<?=base_url()?>assets/user/js/plugins.js"></script>
    <script src="<?=base_url()?>assets/user/js/pages/password-addon.init.js"></script>

    <!-- multi.js -->
    <script src="<?=base_url()?>assets/user/libs/multi.js/multi.min.js"></script>
    <!-- autocomplete js -->
    <script src="<?=base_url()?>assets/user/libs/@tarekraafat/autocomplete.js/autoComplete.min.js"></script>

    <!-- init js -->
    <script src="<?=base_url()?>assets/user/js/pages/form-advanced.init.js"></script>
    <!-- input spin init -->
    <script src="<?=base_url()?>assets/user/js/pages/form-input-spin.init.js"></script>
    <!-- input flag init -->
    <!--<script src="<?//=base_url()?>assets/user/js/pages/flag-input.init.js"></script>-->
    <?php include('flag-input.php')?>
    <!-- App js -->
    <script src="<?=base_url()?>assets/user/js/app.js"></script>

</body>
</html>
