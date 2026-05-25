<nav class="navbar navbar-expand-lg navbar-dark"
  style="background-color: #27ae60; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="homepage.php">🧑 Welcome Admin </a>

    <!-- Toggler button for mobile view -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navigation links -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="admin_donor.php">Donor</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_status.php">Status</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_receiver.php">Receiver</a></li>
        <li class="nav-item"><a class="nav-link" href="homepage.php">HOME</a></li>

        <!-- 🔴 Logout Button with Modal Trigger -->
        <li class="nav-item">
          <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right"></i> Logout
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>