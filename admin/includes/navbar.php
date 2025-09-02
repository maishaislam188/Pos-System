<nav class="sb-topnav navbar navbar-expand shadow-sm" 
     style="background-color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">

  <!-- Navbar Brand -->
  <a class="navbar-brand ps-3 d-flex align-items-center" href="index.php">
    <img src="../assets/images/logo.png" alt="Logo" style="height: 50px; width: auto;">
    <span style="font-size: 25px; font-weight:semi-bold;">EZInventory</span>
  </a>

  <!-- Sidebar Toggle -->
  <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!" 
          style="color: black;">
    <i class="fas fa-bars"></i>
  </button>

  <!-- Navbar User (aligned right) -->
  <ul class="navbar-nav ms-auto me-3 me-lg-4">
    <li class="nav-item dropdown d-flex align-items-center">
      <a class="nav-link dropdown-toggle d-flex align-items-center" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" 
         style="color: black; gap: 6px;">
        <i class="fas fa-user fa-fw"></i>
        <span><?= $_SESSION['loggedInUser']['name']; ?></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
        <li><a class="dropdown-item" href="#!">Settings</a></li>
        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
        <li><hr class="dropdown-divider" /></li>
        <li><a class="dropdown-item text-danger" href="../logout.php">Logout</a></li>
      </ul>
    </li>
  </ul>
</nav>
