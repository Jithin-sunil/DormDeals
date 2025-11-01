<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit'])){
    if($_SESSION['otp']==$_POST['txt_otp']){
        
       ?>
       <script>
        alert('OTP Validated')
        window.location="ResetPassword.php"
        </script>
       <?php
    }
    else{
        ?>
        <script>
            alert('OTP Incorrect')
            </script>
        <?php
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
    <title>OTP Verification - Dorm Deals</title>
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
            letter-spacing: 0.5em;
            text-align: center;
            font-size: 1.5em;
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

        /* OTP Timer styles */
        .otp-timer {
            text-align: center;
            margin-top: 15px;
            color: #602408ff;
            font-size: 0.9em;
        }

        .resend-link {
            color: #602408ff;
            text-decoration: none;
            cursor: pointer;
        }

        .resend-link:hover {
            text-decoration: underline;
        }

        .resend-link.disabled {
            color: #999;
            cursor: not-allowed;
            text-decoration: none;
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
                                    alt="otp verification form" class="img-fluid" style="border-radius: 1rem 0 0 1rem; height: 100%; object-fit: cover;" />
                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">
                                    <form method="post" id="otpForm">
                                        <div class="d-flex align-items-center mb-4 pb-2">
                                            <i class="fas fa-cubes fa-2x me-3 brand-text"></i>
                                            <span class="h1 fw-bold mb-0 brand-text">Dorm Deals</span>
                                        </div>

                                        <h5 class="fw-normal mb-4" style="letter-spacing: 1px;">Verify your email</h5>
                                        <p class="text-muted mb-4">Please enter the 6-digit code sent to your email address.</p>

                                        <div class="float-container">
                                            <input type="text" id="txt_otp" class="form-control form-control-lg" 
                                                name="txt_otp" required maxlength="6" pattern="[0-9]*" 
                                                inputmode="numeric" autocomplete="one-time-code" />
                                            <label for="txt_otp">Verification Code</label>
                                        </div>

                                        <div class="otp-timer">
                                            Time remaining: <span id="timer">05:00</span><br>
                                            <a href="#" class="resend-link disabled" id="resendLink">Resend Code</a>
                                        </div>

                                        <div class="pt-1 mb-4 mt-4">
                                            <button type="submit" class="btn btn-login btn-lg btn-block w-100" name="btn_submit">
                                                Verify Code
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
        // OTP input validation
        document.getElementById('txt_otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Form validation
        document.getElementById('otpForm').addEventListener('submit', function(e) {
            const otp = document.getElementById('txt_otp').value;
            
            if (!otp) {
                e.preventDefault();
                alert('Please enter the verification code.');
                return false;
            }
            
            if (otp.length !== 6) {
                e.preventDefault();
                alert('Please enter a valid 6-digit verification code.');
                return false;
            }
            
            return true;
        });

        // Timer functionality
        function startTimer(duration, display, resendLink) {
            let timer = duration, minutes, seconds;
            let interval = setInterval(function () {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = minutes + ":" + seconds;

                if (--timer < 0) {
                    clearInterval(interval);
                    display.textContent = "00:00";
                    resendLink.classList.remove('disabled');
                }
            }, 1000);
        }

        window.onload = function () {
            let fiveMinutes = 60 * 5,
                display = document.querySelector('#timer'),
                resendLink = document.querySelector('#resendLink');
            
            startTimer(fiveMinutes, display, resendLink);

            resendLink.addEventListener('click', function(e) {
                if (!this.classList.contains('disabled')) {
                    e.preventDefault();
                    // Here you would typically make an AJAX call to resend the OTP
                    this.classList.add('disabled');
                    startTimer(fiveMinutes, display, resendLink);
                }
            });
        };
    </script>
</body>
</html>