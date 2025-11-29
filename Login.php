
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" type="text/css" href="Login.css">  
</head>
<body>
<?php
include 'Operations.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['username']) && isset($_POST['password'])) { 
        $username = $_POST['username'];
        $password = $_POST['password'];
        if(validateLogin($username, $password)){ 
            
            $_SESSION['loggedin'] = true;
        
        // Redirect to main page
            header("Location: Main.php");
            exit;
        } else {
            // Redirect back to login page
            header("Location: Login.php?error=1");
            exit;
        }

    }            
}       
else {
?>
    <div class="login-container">
        <form action = "/DP/Login.php" method="post" enctype="multipart/form-data" class="login-form">
            
                <label for="username">UserName</label>
                <input type="text" name="username" id="username" required />            
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required />         
                <label for="captcha">Captcha: <b><?php echo rand(1000, 9999); ?></b></label>
                <input type="text" name="captcha" id="captcha" required />
                <input type="hidden" name="captcha_code" value="<?php echo rand(1000, 9999); ?>" />
                <a href="#" class="forgot-link">Forgot Password?</a>     
                <button type="submit" value="LOGIN">Login</button>
            
        </form>
    </div>
<?php
}
?>                
</body>
</html>
