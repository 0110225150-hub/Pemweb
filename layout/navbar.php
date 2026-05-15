<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><b>Saal</b></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor02" aria-controls="navbarColor02" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarColor02">
      <ul class="navbar-nav me-auto">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="<?= isset($_SESSION['is_login']) ? 'dashboard.php' : 'index.php' ?>?hal=home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= isset($_SESSION['is_login']) ? 'dashboard.php' : 'index.php' ?>?hal=about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= isset($_SESSION['is_login']) ? 'dashboard.php' : 'index.php' ?>?hal=contact">Contact Me</a>
        </li>
      </ul>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">My Studies</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="<?= isset($_SESSION['is_login']) ? 'dashboard.php' : 'index.php' ?>?hal=level">Data Level</a>
            <a class="dropdown-item" href="<?= isset($_SESSION['is_login']) ? 'dashboard.php' : 'index.php' ?>?hal=studies">Data Studies</a>
          </div>
        </li>
      </ul>

      <form class="d-flex mx-auto" style="width: 40%;">
        <input class="form-control me-2" type="search" placeholder="Search...">
        <button class="btn btn-success my-2 my-sm-0" type="submit" fdprocessedid="z1l5z">Search</button>
      </form>
    
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['is_login'])): ?>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
               <i class="bi bi-person-circle"></i> <?= $_SESSION["username"]; ?> - ADMIN
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="dashboard.php?hal=account">Account</a></li>
              <li><a class="dropdown-item" href="#">Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><form action="" method="POST"><button name="logout" class="dropdown-item text-danger">Logout</button></form></li>              
            </ul>
        </li>
        <?php else: ?>
          <li class="nav-item"><a href="login.php" class="nav-link"><b>Login</b></a></li>
        <?php endif; ?>
    </ul>
        
    </div>
  </div>
</nav>