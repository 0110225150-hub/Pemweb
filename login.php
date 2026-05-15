<?php
  session_start();
  include "dataset/database.php"; // WAJIB ada agar $db dikenali

  $login_message = "";

  // Jika sudah login, langsung ke dashboard agar tidak bisa buka halaman login lagi
  if(isset($_SESSION["is_login"])){
    header("location: dashboard.php");
    exit();
  }

  if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM user WHERE username='$username'";
    $result = $db->query($sql);

    if($result->num_rows > 0) {
      $data = $result->fetch_assoc();
      
      // Cek password
      if(password_verify($password, $data['password'])) {
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;
        
        // REDIRECT HANYA JIKA SUKSES
        header("location: dashboard.php");
        exit(); 
      } else {
        $login_message = "Login failed, wrong password!";
      }
    } else {
      $login_message = "Username not found!";
    } 
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="css/bootstrap.css" rel="stylesheet" />
</head>

<body>
  <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow border-success mb-3">
                    <div class="card-body">
                        <h3 class="card-title text-center"><strong>Sign in</strong></h3>
                        <hr>

                        <i><?= $login_message ?></i>
                        <form action="login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" placeholder="Enter Username" name="username" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                                <div class="form-text">Minimum 8-20 characters.</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary" name="login" >Login</button>
                            </div>

                            <div class="form-text text-center flex">Don't have an Account?<a href="register.php" class="nav-link" aria-current="page">Sign Up</a></div>
                        </form> 

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>