<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion shadow-sm bg-white" id="sidenavAccordion" style="width: 250px;">
        <div class="sb-sidenav-menu px-3">
            <div class="nav flex-column">

                <!-- Section: Core -->
                <div class="sb-sidenav-menu-heading text-muted text-uppercase small">
                    <p class="m-0" style="color:#66A6DA">Core</p>
                </div>
                <a class="nav-link d-flex align-items-center text-dark fw-medium" href="index.php">
                    <i class="fas fa-tachometer-alt me-2 text-primary"></i> Dashboard
                </a>

                <!-- Section: Users -->
                <div class="sb-sidenav-menu-heading text-muted text-uppercase">
                    <p class="m-0" style="color:#66A6DA">Users</p>
                </div>

                <!-- Admins -->
                <a class="nav-link d-flex align-items-center justify-content-between text-dark fw-medium"
                    href="#collapseAdmins" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseAdmins">
                    <span class="d-flex align-items-center">
                        <i class="fas fa-user-shield me-2"></i> Admins / Staff
                    </span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="collapse" id="collapseAdmins" data-bs-parent="#sidenavAccordion">
                    <nav class="nav flex-column submenu ps-3">
                        <a class="nav-link" href="admins.php"><i class="fas fa-user me-2"></i>View Admin</a>
                        <a class="nav-link" href="admin-create.php"><i class="fas fa-plus-circle me-2"></i>Create Admin</a>
                    </nav>
                </div>

                <!-- Customers -->
                <a class="nav-link d-flex align-items-center justify-content-between text-dark fw-medium"
                    href="#collapseCustomer" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCustomer">
                    <span class="d-flex align-items-center">
                        <i class="fas fa-users me-2"></i> Customer / User
                    </span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="collapse" id="collapseCustomer" data-bs-parent="#sidenavAccordion">
                    <nav class="nav flex-column submenu ps-3">
                        <a class="nav-link" href="customers.php"><i class="fas fa-eye me-2"></i>View Customers</a>
                        <a class="nav-link" href="customer-create.php"><i class="fas fa-user-plus me-2"></i>Create Customer</a>
                    </nav>
                </div>

                <!-- Section: Products -->
                <div class="sb-sidenav-menu-heading text-muted text-uppercase">
                    <p class="m-0" style="color:#66A6DA">Products</p>
                </div>

                <!-- Category -->
                <a class="nav-link d-flex align-items-center justify-content-between text-dark fw-medium"
                    href="#collapseCategory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCategory">
                    <span class="d-flex align-items-center">
                        <i class="fas fa-list-alt me-2"></i> Category
                    </span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="collapse" id="collapseCategory" data-bs-parent="#sidenavAccordion">
                    <nav class="nav flex-column submenu ps-3">
                        <a class="nav-link" href="categories.php"><i class="fas fa-tags me-2"></i>View Category</a>
                        <a class="nav-link" href="category-create.php"><i class="fas fa-plus-circle me-2"></i>Create Category</a>
                    </nav>
                </div>

                <!-- Product -->
                <a class="nav-link d-flex align-items-center justify-content-between text-dark fw-medium"
                    href="#collapseProduct" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseProduct">
                    <span class="d-flex align-items-center">
                        <i class="fas fa-box-open me-2"></i> Product
                    </span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="collapse" id="collapseProduct" data-bs-parent="#sidenavAccordion">
                    <nav class="nav flex-column submenu ps-3">
                        <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>View Product</a>
                        <a class="nav-link" href="product-create.php"><i class="fas fa-plus-circle me-2"></i>Create Product</a>
                    </nav>
                </div>
                <!-- Section: Orders -->
                <div class="sb-sidenav-menu-heading text-muted text-uppercase">
                    <p class="m-0" style="color:#66A6DA">Orders</p>
                </div>
                <a class="nav-link d-flex align-items-center justify-content-between text-dark fw-medium"
                    href="#collapseOrder" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseOrder">
                    <span class="d-flex align-items-center">
                        <i class="fas fa-shopping-cart me-2"></i> Orders
                    </span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="collapse" id="collapseOrder" data-bs-parent="#sidenavAccordion">
                    <nav class="nav flex-column submenu ps-3">
                        <a class="nav-link" href="orders.php"><i class="fas fa-plus-circle me-2"></i>View Order</a>
                        <a class="nav-link" href="order-create.php"><i class="fas fa-plus-circle me-2"></i>Create Order</a>
                    </nav>
                </div>

            </div>
        </div>
    </nav>
</div>