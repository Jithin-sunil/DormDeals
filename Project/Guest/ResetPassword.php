<?php
session_start();
include("../Assets/Connection/Connection.php");


if(isset($_POST['btn_submit'])){
    $pass=$_POST['txt_pass'];
    $cpass=$_POST['txt_cpass'];
    if($pass==$cpass){
        if(isset($_SESSION['ruid'])){ 
            $updQry="update tbl_user set user_password='".$pass."' where user_id=".$_SESSION['ruid'];
            if($Con->query($updQry)){
                ?>
                <script>
                    alert("Password Updated")
                    window.location="LogOut.php"
                    </script>
                <?php
            }
        }
       
        else{
            ?>
            <script>
                alert('Something went wrong')
                    window.location="LogOut.php"
                </script>
            <?php
        }
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet"/>
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet"/>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Reset Password - Dorm Deals</title>
    <style>
        body {
            background-color: #a2b94eff;
            font-family: 'Roboto', sans-serif;
        }
        .login-card {
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .brand-text {
            color: #602408ff;
            font-weight: 700;
        }
        .btn-login {
            background-color: #602408ff;
            color: white;
        }
        .btn-login:hover {
            background-color: #4a1d06;
            color: white;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #060606ff;
        }
        
        /* Float label styles */
        .float-container {
            position: relative;
            margin-bottom: 20px;
        }
        
        .float-container input {
            border: none;
            border-bottom: 1px solid #1d1c1cff;
            border-radius: 0;
            padding-left: 0;
            background: transparent;
        }
        
        .float-container input:focus {
            box-shadow: none;
            border-bottom: 2px solid #c2470eff;
        }
        
        .float-container label {
            position: absolute;
            top: -20px;
            left: 0;
            font-size: 12px;
            color: #602408ff;
            opacity: 1;
            transition: all 0.2s ease;
            pointer-events: none;
        }
        
        .float-container input:focus + label {
            color: #602408ff;
        }
    </style>
</head>
<body>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    
    <section class="vh-100 d-flex align-items-center">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col col-xl-10">
                    <div class="card login-card">
                        <div class="row g-0">
                            <div class="col-md-6 col-lg-5 d-none d-md-block">
                                <img src="../Assets/Templates/Main/images/search_background.jpg"
                                    alt="reset password form" class="img-fluid" style="border-radius: 1rem 0 0 1rem; height: 100%; object-fit: cover;" />
                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">
                                    <form method="post" id="resetForm">
                                        <div class="d-flex align-items-center mb-4 pb-2">
                                            <i class="fas fa-cubes fa-2x me-3 brand-text"></i>
                                            <span class="h1 fw-bold mb-0 brand-text">Dorm Deals</span>
                                        </div>

                                        <h5 class="fw-normal mb-4" style="letter-spacing: 1px;">Reset your password</h5>
                                        <p class="text-muted mb-4">Please enter your new password below.</p>

                                        <div class="float-container position-relative">
                                            <input type="password" id="txt_pass" class="form-control form-control-lg" name="txt_pass" required />
                                            <label for="txt_pass">New Password</label>
                                            <span class="password-toggle" onclick="togglePassword('txt_pass')">
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>

                                        <div class="float-container position-relative">
                                            <input type="password" id="txt_cpass" class="form-control form-control-lg" name="txt_cpass" required />
                                            <label for="txt_cpass">Confirm Password</label>
                                            <span class="password-toggle" onclick="togglePassword('txt_cpass')">
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>

                                        <div class="pt-1 mb-4">
                                            <button type="submit" class="btn btn-login btn-lg btn-block w-100" name="btn_submit">
                                                Change Password
                                            </button>
                                        </div>

                                        <div class="d-flex justify-content-between mb-4">
                                            <a class="small text-muted" href="Login.php">Back to Login</a>
                                        </div>
                                        
                                        <div class="border-top pt-3">
                                            <div class="d-flex">
                                                <a href="#!" class="small text-muted me-3">Terms of use</a>
                                                <a href="#!" class="small text-muted">Privacy policy</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const icon = event.currentTarget.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Form validation
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            const password = document.getElementById('txt_pass').value;
            const confirmPassword = document.getElementById('txt_cpass').value;
            
            if (!password || !confirmPassword) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match.');
                return false;
            }
            
            // Password strength validation
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long.');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>