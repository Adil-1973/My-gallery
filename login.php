<?php
ob_start(); 
session_start();
include 'includes/db.php';
$error = '';

if(isset($_POST['submit'])){
    $username=trim($_POST["username"]);
    $password=$_POST["password"];

    $sql="select * from users where username='".$username."' AND password = '".$password."' ";
    $result=$conn->query($sql);

    if($result->num_rows > 0){
        $_SESSION['username']=$username;
        $_SESSION['admin_id']=$admin_id;
    header("location:admin/dashboard.php");
    die();
    }
    else{
        $error="incorrect username or password";
        

    }



}
?>
<!-- ✅ HTML starts AFTER PHP block -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-4 text-center">Admin Login</h4>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit" name="submit" >Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>