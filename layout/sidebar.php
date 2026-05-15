<div class="list-group">
  <a href="#" class="list-group-item list-group-item-action active">MAIN MENU</a>
  <a href="dashboard.php" class="list-group-item list-group-item-action">Dashboard</a>
  <a href="<?= isset($_SESSION['is_login']) ? 'dashboard.php' : 'index.php' ?>?hal=about" class="list-group-item list-group-item-action">About</a>
  <a href="<?= isset($_SESSION['is_login']) ? 'dashboard.php' : 'index.php' ?>?hal=contact" class="list-group-item list-group-item-action">Contact Me</a>
</div>
