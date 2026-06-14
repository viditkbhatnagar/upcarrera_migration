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
            <img src="<?=base_url(get_site_logo())?>" alt="Logo" style="width: 60px; margin-bottom: 1rem;">
        </div>
        <h5 class="text-primary">Welcome Back!</h5>
        <p class="text-muted mb-4">Login to continue to <?=get_site_title()?></p>
        <div class="p-1 mb-3">
            <?php
            if (!empty($error)){
                alert_danger_dismiss($error);
            }
            ?>
        </div>

        <form action="" method="post">
            <!-- Hidden input for type (1: Phone, 2: Email) -->
            <input type="hidden" name="type" id="type-input" value="1">
            
            <!-- Phone Input -->
            <div id="phone-input-group">
                <label class="form-label">Enter Your Mobile Number</label>
                <p class="text-muted text-start">We will send an OTP for verification</p>
                <div class="input-group" data-input-flag>
                    <button class="btn btn-light border" type="button" name="country_code" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?=base_url()?>assets/user/images/flags/in.svg" alt="flag img" height="20" class="country-flagimg rounded">
                        <span class="ms-2 country-codeno">+ 91</span>
                    </button>
                    <input type="hidden" name="country_code" value="91">
                    <input type="text" class="form-control rounded-end flag-input" value="" name="phone" placeholder="Mobile number" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                    <div class="dropdown-menu w-100">
                        <div class="p-2 px-3 pt-1 searchlist-input">
                            <input type="text" class="form-control form-control-sm border search-countryList" placeholder="Search country name or country code..." />
                        </div>
                        <ul class="list-unstyled dropdown-menu-list mb-0"></ul>
                    </div>
                </div>
            </div>

            <!-- Email Input (Initially hidden) -->
            <div id="email-input-group" style="display: none;">
                <label class="form-label">Enter Your Email Address</label>
                <p class="text-muted text-start">We will send an OTP for verification</p>
                <input type="email" class="form-control" name="email" placeholder="Email address" />
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-hover btn-link text-white">Sign In</button>
                <div class="mt-2">
                    <button type="button" class="btn btn-light mb-3" id="switch-to-email">Login with Email</button>
                </div>
                <p class="mt-1"><a href="<?= base_url('login/index')?>" class="text-primary fw-semibold">Admin Login</a></p>
            </div>
        </form>

        <footer>
            <p class="mb-0">&copy; <small>Powered by <a href="https://trogonmedia.com">Trogon Media</a></small></p>
        </footer>

    </div>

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

    <!-- Script to Toggle between Phone and Email Fields -->
    <script>
        document.getElementById('switch-to-email').addEventListener('click', function() {
            var emailGroup = document.getElementById('email-input-group');
            var phoneGroup = document.getElementById('phone-input-group');
            var typeInput = document.getElementById('type-input');
            var switchBtn = document.getElementById('switch-to-email');

            if (emailGroup.style.display === 'none') {
                emailGroup.style.display = 'block';
                phoneGroup.style.display = 'none';
                typeInput.value = '2';
                switchBtn.textContent = 'Login with Phone';
            } else {
                emailGroup.style.display = 'none';
                phoneGroup.style.display = 'block';
                typeInput.value = '1';
                switchBtn.textContent = 'Login with Email';
            }
        });
    </script>
</body>
</html>
