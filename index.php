<?php include('includes/header.php'); ?>
<?php if (isset($_SESSION['loggedIn'])) { } ?>

<!-- Background and Style -->


<!-- Login Form -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card login-card p-4">
                <div class="card-body">
                    <!-- Logo -->
                    <div class="logo-container">
                        <img src="assets/images/logo.png" alt="EZInventory Logo">
                    </div>

                    <!-- Company Name -->
                    <div class="company-name">EZInventory</div>
                    
                    <!-- Header -->
                    <h5 class="login-header mb-4">Sign in to your account</h5>
                    
                    <?php alertMessage(); ?>

                    <!-- Form -->
                    <form action="login-code.php" method="POST">
                        <div class="mb-3 input-group">
                            <i class="fa fa-envelope form-icon"></i>
                            <input type="email" name="email" class="form-control rounded-4" required placeholder="admin@email.com">
                        </div>
                        <div class="mb-3 input-group">
                            <i class="fas fa-lock form-icon"></i>
                            <input type="password" name="password" class="form-control rounded-4" required placeholder="*********">
                        </div>
                        <button type="submit" name="loginBtn" class="btn btn-primary w-100">Sign In</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include('includes/footer.php'); ?>
