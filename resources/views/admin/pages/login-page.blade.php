<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>High Energy Mind</title>
    <!-- Favicon icon -->
    <link href="{{ URL('public/assets/css/style.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;family=Roboto:wght@100;300;400;500;700;900&amp;display=swap" rel="stylesheet">
</head>
<body class="h-100">
    <div class="authincation h-100 bg-white">
        <div class="container-fluid h-100">
            <div class="row h-100 ">
                <div class="col-md-6 left-block" style="background:#053343; height: 100%; width: 100%;">
                    <div class="d-flex align-items-center w-100 justify-content-center vh-100 flex-column">
                        <div>
                            <img src="{{ URL('public/assets/images/login-bg.png') }}" alt=""/>
                        </div>
                        <h1 class="text-white pt-4">Welcome, Back !</h1>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="authincation-content">
                        <p class="text-center pt-5 mb-0"><img src="{{ URL('public/assets/images/logo-blue.svg') }}" alt="" width="150px"/></p>
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <h3 class="text-center mb-5">Sign in your account</h3>
                                    <form name="loginForm" id="loginForm">
                                        @csrf
                                        <div class="form-group">
                                            <label class="mb-1">Email</label>
                                            <input type="email" id="loginemail" name="loginemail" type="email" class="form-control" placeholder="Enter E-mail">
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1">Password</label>
                                            <input id="loginpwd" name="loginpwd" type="password" class="form-control" placeholder="Enter password">
                                            <i class="toggle-password fa fa-fw fa-eye-slash"></i>
                                        </div>
                                        <div class="text-center">
                                             <button type="submit" class="btn btn-primary btn-block font-w100">Sign In</button>
                                            <div id="loginFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                         </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="{{ URL('public/assets/js/global.min.js') }}"></script>
	<script src="{{ URL('public/assets/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ URL('public/assets/js/custom.min.js') }}"></script>
    <script src="{{ URL('public/assets/js/deznav-init.js') }}"></script>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/additional-methods.min.js"></script>
    <script src="{{ URL('public/assets/js/adminscript.js') }}"></script>
</body>
</html>