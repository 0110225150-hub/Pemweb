<?php 
    session_start();
    if(isset($_POST['logout'])){
        session_unset();
        session_destroy();
        header("location: index.php");
        exit();
    }

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Personal Website</title>
   <link href="css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>

    <div class="container-fluid p-0"> <header>
      <div class="row g-0">
        <div class="col-md-12">
          <?php include_once 'layout/header.php'; ?>
        </div>
      </div>
      <div class="row g-0">
        <div class="col-md-12">
          <?php include_once 'layout/navbar.php'; ?>
        </div>
      </div>
    </header>

    <main class="px-4 mt-4"> 
      <div class="row">
        <div class="col-md-3">
          <?php include_once 'layout/sidebar.php'; ?>
        </div>

    <div class="col-md-9">
    <?php 
    if (isset($_GET['hal'])) {
        $halaman = $_GET['hal'];

        if ($halaman == "home") {
            include "layout/home.php";
        } elseif ($halaman == "about") {
            include "layout/about.php";
        } elseif ($halaman == "contact") {
            include "layout/contact.php";
        } elseif ($halaman == "account"){
            include "layout/account.php";
        } elseif ($halaman == "level") {
            include "layout/level.php";
        } elseif ($halaman == "studies") {
            include "layout/studies.php";
        } else {
            echo "Halaman tidak ditemukan!";
        }
    } else {
        include "layout/home.php";
    }
    ?>
      </div>
    </div>
    </main>

    <footer class="mt-5">
      <hr>
      <div class="row g-0">
        <div class="col-md-12 text-center">
          <?php include_once 'layout/footer.php'; ?>
        </div>
      </div>
    </footer>
</div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>