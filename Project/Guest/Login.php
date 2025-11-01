<?php
session_start();
include("../Assets/Connection/Connection.php");

$error_message = "";

if(isset($_POST["btn_login"]))
{
    $email = $_POST["txt_email"];
    $password = $_POST["txt_password"];
    
    // Input validation
    if(empty($email) || empty($password)) {
        $error_message = "Please enter both email and password.";
    } else {
        $selAdmin = "select * from tbl_admin where admin_email='".$email."' and admin_password= '".$password."'";
        $resultAdmin = $Con->query($selAdmin);
        
        if($resultAdmin && $rowAdmin = $resultAdmin->fetch_assoc())
        {
            $_SESSION["aid"] = $rowAdmin["admin_id"];
            header("Location:../Admin/HomePage.php");
            exit();
        }
        
        $seluser = "select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
        $resultUser = $Con->query($seluser);
        
        if($resultUser && $rowUser = $resultUser->fetch_assoc())
        {
            $_SESSION["uid"] = $rowUser["user_id"];
            header("Location:../User/HomePage.php");
            exit();
        }
        
        // If neither admin nor user found
        $error_message = "Invalid email or password. Please try again.";
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet"/>
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet"/>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login - Dorm Deals</title>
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
                                    alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem; height: 100%; object-fit: cover;" />
                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">
                                    <form method="post" id="loginForm">
                                        <div class="d-flex align-items-center mb-4 pb-2">
                                            <i class="fas fa-cubes fa-2x me-3 brand-text"></i>
                                            <span class="h1 fw-bold mb-0 brand-text">Dorm Deals</span>
                                        </div>

                                        <h5 class="fw-normal mb-4" style="letter-spacing: 1px;">Sign into your account</h5>
                                        
                                        <?php if(!empty($error_message)): ?>
                                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                            <?php echo $error_message; ?>
                                            <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                        <?php endif; ?>

                                        <div class="float-container">
                                            <input type="email" id="txt_email" class="form-control form-control-lg" name="txt_email" 
                                                value="<?php echo isset($_POST['txt_email']) ? htmlspecialchars($_POST['txt_email']) : ''; ?>" required />
                                            <label for="txt_email">Email address</label>
                                        </div>

                                        <div class="float-container position-relative">
                                            <input type="password" id="txt_password" class="form-control form-control-lg" name="txt_password" required />
                                            <label for="txt_password">Password</label>
                                            <span class="password-toggle" id="passwordToggle">
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>

                                        <div class="pt-1 mb-4">
                                            <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-login btn-lg btn-block w-100" name="btn_login">
                                                Login
                                            </button>
                                        </div>

                                        <div class="d-flex justify-content-between mb-4">
                                            <a class="small text-muted" href="ForgotPassword.php">Forgot password?</a>
                                            <a href="#!" class="small text-muted">Register here</a>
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
        document.getElementById('passwordToggle').addEventListener('click', function() {
            const passwordInput = document.getElementById('txt_password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('txt_email').value;
            const password = document.getElementById('txt_password').value;
            
            if (!email || !password) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            // Basic email validation
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return false;
            }
            
            return true;
        });
        
        // Initialize labels for pre-filled values
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('txt_email');
            if (emailInput.value) {
                emailInput.focus();
                emailInput.blur();
            }
        });
    </script>
</body>
</html>