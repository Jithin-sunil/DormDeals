<?php
session_start();
include("../Assets/Connection/Connection.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Assets/phpMail/src/Exception.php';
require '../Assets/phpMail/src/PHPMailer.php';
require '../Assets/phpMail/src/SMTP.php';

function generateOTP($length = 6) {
    $digits = '0123456789';
    $otp = '';
    for ($i = 0; $i < $length; $i++) {
        $otp .= $digits[rand(0, strlen($digits) - 1)];
    }
    return $otp;
}

function otpEmail($email,$otp){
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'dormdeals1992@gmail.com'; // Your gmail
    $mail->Password = 'lqjo lpwm hvne szjs'; // Your gmail app password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;
  
    $mail->setFrom('dormdeals1992@gmail.com'); // Your gmail
  
    $mail->addAddress($email);
  
    $mail->isHTML(true);
    $message = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your OTP Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: #fff;
            border-radius: 5px;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .footer {
            font-size: 12px;
            color: #999;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Your OTP Code
        </div>
        <p>Hello,</p>
        <p>Here is your One-Time Password (OTP) for verification:</p>
        <h2 style="font-size: 36px; color: #333;">' . $otp . '</h2>
        <p>This OTP is valid for the next 5 minutes. Please use it to complete your verification process.</p>
        <p>If you did not request this OTP, please ignore this email or contact support if you have concerns.</p>
        <p>Best regards,<br>Company Name</p>
        <div class="footer">
            This is an automated message. Please do not reply.
        </div>
    </div>
</body>
</html>
';
    $mail->Subject = "Reset your password";  //Your Subject goes here
    $mail->Body = $message; //Mail Body goes here
  if($mail->send())
  {
    ?>
<script>
    alert("Email Send")
    window.location="OTP_validator.php";
</script>
    <?php
  }
  else
  {
    ?>
<script>
    alert("Email Failed")
</script>
    <?php
  }
}

if(isset($_POST['btn_submit'])){
    $email=$_POST['txt_email'];
    $selUser="select * from tbl_user where user_email='".$email."'";	
	
	$resUser=$Con->query($selUser);
   
    $otp = generateOTP();
    $_SESSION['otp'] = $otp;
    if($userData=$resUser->fetch_assoc())
	{
		$_SESSION['ruid'] = $userData['user_id'];
		otpEmail($email,$otp);
	}
	
	else{
	?>
    	<script>
		alert("Account Doesn't Exists")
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
    <title>Forgot Password - Dorm Deals</title>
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
                                    alt="forgot password form" class="img-fluid" style="border-radius: 1rem 0 0 1rem; height: 100%; object-fit: cover;" />
                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">
                                    <form method="post" id="resetForm">
                                        <div class="d-flex align-items-center mb-4 pb-2">
                                            <i class="fas fa-cubes fa-2x me-3 brand-text"></i>
                                            <span class="h1 fw-bold mb-0 brand-text">Dorm Deals</span>
                                        </div>

                                        <h5 class="fw-normal mb-4" style="letter-spacing: 1px;">Reset your password</h5>
                                        <p class="text-muted mb-4">Enter your email address and we'll send you an OTP to reset your password.</p>

                                        <div class="float-container">
                                            <input type="email" id="txt_email" class="form-control form-control-lg" name="txt_email" required />
                                            <label for="txt_email">Email address</label>
                                        </div>

                                        <div class="pt-1 mb-4">
                                            <button type="submit" class="btn btn-login btn-lg btn-block w-100" name="btn_submit">
                                                Send Reset Code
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
        // Form validation
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            const email = document.getElementById('txt_email').value;
            
            if (!email) {
                e.preventDefault();
                alert('Please enter your email address.');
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
    </script>
</body>
</html>