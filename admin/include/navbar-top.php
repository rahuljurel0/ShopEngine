<nav class="sb-topnav navbar navbar-expand navbar-dark" style="background-color: #1e1e2f;">

    <a class="navbar-brand ps-3 d-flex align-items-center" href="index.php">
        <span class="fw-semibold">Phoniex Admin</span>
    </a>


    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0 text-white" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>


    <ul class="navbar-nav ms-auto me-3 me-lg-4 align-items-center">

        <li class="nav-item me-3">
            <a class="nav-link text-white" href="#"><i class="fas fa-search"></i></a>
        </li>
        <li class="nav-item dropdown me-3">
            <a class="nav-link text-white" href="#" role="button">
                <i class="fas fa-bell"></i>
            </a>
        </li>
        <?php if (isset($_SESSION['auth_user'])): ?>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="images/user.jpg" alt="User" width="32" height="32" class="rounded-circle me-2">
                <span><?= htmlspecialchars($_SESSION['auth_user']['user_name']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="logout.php" method="POST" class="m-0">
                        <button type="submit" name="logout_btn" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </li>
        <?php endif; ?>
    </ul>
</nav>
