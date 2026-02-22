<?php
include 'config.php';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows>0){
        $user = $result->fetch_assoc();
        if(password_verify($password,$user['password'])){
            $_SESSION['user']=$user['username'];
            $_SESSION['role']=$user['role'];
            $_SESSION['user_id']=$user['id'];
            if($user['role'] == 'admin'){
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Phone Shop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow: hidden;
    }
    
    .login-wrapper {
        min-height: 100vh;
        display: flex;
    }
    
    /* Left Side - Brand & Info */
    .login-brand {
        flex: 1;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        padding: 40px;
        position: relative;
        overflow: hidden;
    }
    
    .login-brand::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .login-brand::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -30%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .brand-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }
    
    .brand-icon {
        font-size: 5rem;
        margin-bottom: 20px;
        display: block;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .brand-title {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 15px;
    }
    
    .brand-subtitle {
        font-size: 1rem;
        opacity: 0.9;
        margin-bottom: 30px;
    }
    
    .brand-features {
        text-align: left;
        margin-top: 40px;
    }
    
    .feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        opacity: 0.95;
    }
    
    .feature-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1.2rem;
    }
    
    /* Right Side - Login Form */
    .login-form-container {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
        background: #f8f9fa;
    }
    
    .login-form-box {
        width: 100%;
        max-width: 400px;
    }
    
    .form-title {
        font-size: 2rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }
    
    .form-subtitle {
        color: #666;
        margin-bottom: 30px;
        font-size: 0.95rem;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    
    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: white;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        outline: none;
    }
    
    .input-icon {
        position: relative;
    }
    
    .input-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 1rem;
    }
    
    .input-icon input {
        padding-left: 45px;
    }
    
    .login-btn {
        width: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 10px;
        padding: 13px;
        font-weight: 600;
        font-size: 1rem;
        color: white;
        transition: all 0.3s ease;
        margin-top: 10px;
    }
    
    .login-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .login-btn:active {
        transform: translateY(-1px);
    }
    
    .alert-danger {
        border: none;
        border-radius: 10px;
        background-color: #ffe5e5;
        color: #d32f2f;
        border-left: 4px solid #d32f2f;
        margin-bottom: 20px;
    }
    
    .divider {
        text-align: center;
        margin: 25px 0;
        position: relative;
        color: #999;
        font-size: 0.9rem;
    }
    
    .divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #e0e0e0;
    }
    
    .divider span {
        position: relative;
        background: #f8f9fa;
        padding: 0 10px;
    }
    
    .register-link {
        text-align: center;
        padding-top: 10px;
    }
    
    .register-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .register-link a:hover {
        color: #764ba2;
    }
    
    .demo-info {
        background: #f0f4ff;
        border-left: 4px solid #667eea;
        padding: 12px 15px;
        border-radius: 6px;
        font-size: 0.85rem;
        color: #667eea;
        margin-top: 20px;
        display: none;
    }
    
    .demo-info strong {
        display: block;
        margin-bottom: 5px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .login-wrapper {
            flex-direction: column;
        }
        
        .login-brand {
            padding: 30px;
            min-height: 250px;
            justify-content: flex-start;
            padding-top: 40px;
        }
        
        .brand-features {
            display: none;
        }
        
        .login-form-container {
            padding: 20px;
        }

     
    }
</style>
</head>
<body>
<div class="login-wrapper">
    <!-- Left Side -->
    <div class="login-brand">
        <div class="brand-content">
            <span class="brand-icon">📱</span>
            <h1 class="brand-title">Phone Shop</h1>
            <p class="brand-subtitle">Premium Mobile Devices</p>
            
            <div class="brand-features">
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <div>Original & Authentic Phones</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <div>Best Prices Guaranteed</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <div>Fast & Secure Delivery</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <div>24/7 Customer Support</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Side -->
    <div class="login-form-container">
        <div class="login-form-box">
            <h2 class="form-title">Welcome Back</h2>
            <p class="form-subtitle">Sign in to your account to continue</p>
            
            <?php if(isset($error)) echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <strong>Login Failed!</strong> ".htmlspecialchars($error, ENT_QUOTES, 'UTF-8')."
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>"; ?>
            
            <form method="POST" novalidate>
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" class="form-control" placeholder="Enter your username" required autofocus>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                    </div>
                </div>
                
                <button type="submit" name="login" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>
            
            <div class="divider">
                <span>New to Phone Shop?</span>
            </div>
            
            <div class="register-link">
                <p>Don't have an account? <a href="register.php">Create one now</a></p>
            </div>
            
            <div class="demo-info">
                <strong>Demo Credentials:</strong>
                Admin: admin / 123<br>
                Customer: customer / 123
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
