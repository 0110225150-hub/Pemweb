<?php
    session_start();
    include "dataset/database.php";

    $register_message = "";

    if(isset($_SESSION["is_login"])){
        header("location: dashboard.php");
        exit();
    }

    if(isset($_POST["signup"])) {
        $username = $_POST["username"];
        $password = $_POST["password"];

        $hash_password = password_hash($password, PASSWORD_DEFAULT);

        try{
            $sql = "INSERT INTO user (username, password) VALUES ('$username', '$hash_password')";

            if($db->query($sql)) {
                $_SESSION["username"] = $username;
                $_SESSION['is_login'] = true;
                header("location: dashboard.php");
                exit();
            }
            else {
                $register_message = "Sign up failed, please try again";
            }
        } catch(mysqli_sql_exception) {
                $register_message = "Username already exists";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="css/bootstrap.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="card-title text-center"><strong>Sign Up</strong></h3>
                        <hr>

                        <i><?= $register_message ?></i>
                        <form action="register.php" method="POST">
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
                                <button type="submit" class="btn btn-primary" name="signup">Register</button>
                            </div>

                            <div class="form-text flex text-center">Already have an Account?<a href="login.php" class="nav-link" aria-current="page"> Sign in</a></div>
                        </form> 

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>