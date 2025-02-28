<!-- Import Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

<style>
/* Apply Montserrat globally */
body, html {
  font-family: 'Montserrat', sans-serif !important;
}

/* Custom green shades for better visual contrast */
.topbar-green {
  background-color: #1b5e20 !important; /* deep green */
  color: white !important;
}

.sidebar-green {
  background-color: #2e7d32 !important; /* lighter green */
  color: white !important;
}

.sidebar-green a {
  color: white !important;
  font-weight: 500;
}

.sidebar-green a:hover {
  background-color: #1b5e20 !important; /* darker hover effect */
}

h5, span, a, button {
  font-family: 'Montserrat', sans-serif !important;
}
</style>

<!-- Top bar -->
<div class="w3-bar w3-top topbar-green w3-large" style="z-index:4">
  <button class="w3-bar-item w3-button w3-hide-large w3-hover-none w3-hover-text-light-grey" onclick="w3_open();">
    <i class="fa fa-bars"></i> Menu
  </button>
  <span class="w3-bar-item w3-right"><?php echo NAME_X; ?></span>
</div>

<!-- Sidebar/menu -->
<nav class="w3-sidebar w3-collapse sidebar-green w3-animate-left" style="z-index:3;width:300px;" id="mySidebar"><br>
  <div class="w3-container w3-row">
    <div class="w3-col s4">
      <img src="theme/default_avatar.jpg" class="w3-circle w3-margin-right" style="width:46px">
    </div>
    <div class="w3-col s8 w3-bar">
      <span>Welcome, <strong><?php echo ucwords($_SESSION['user']); ?></strong></span><br>
    </div>
  </div>
  <hr>
  <div class="w3-container">
    <h5>Menu</h5> 
  </div>
  <div class="w3-bar-block">
    <a href="#" class="w3-bar-item w3-button w3-padding-16 w3-hide-large w3-dark-grey w3-hover-black" 
       onclick="w3_close()" title="close menu">
       <i class="fa fa-remove fa-fw"></i> Close Menu
    </a>
    <a href="dashboard.php" class="w3-bar-item w3-button w3-padding" style="background-color:#1b5e20;">
      <i class="fa fa-users fa-fw"></i> Dashboard 
    </a>
    <a href="manage-pig.php" class="w3-bar-item w3-button w3-padding">
      <i class="fa fa-eye fa-fw"></i> Manage Livestock
    </a>
    <a href="manage-breed.php" class="w3-bar-item w3-button w3-padding">
      <i class="fa fa-users fa-fw"></i> Manage Disease
    </a>
    <a href="manage-quarantine.php" class="w3-bar-item w3-button w3-padding">
      <i class="fa fa-diamond fa-fw"></i> Reports
    </a>
    <a href="logout.php" class="w3-bar-item w3-button w3-padding">
      <i class="fa fa-power-off fa-fw"></i> Log out
    </a><br><br>
  </div>
</nav>

<!-- Overlay effect when opening sidebar on small screens -->
<div class="w3-overlay w3-hide-large w3-animate-opacity" 
     onclick="w3_close()" 
     style="cursor:pointer" 
     title="close side menu" 
     id="myOverlay">
</div>
