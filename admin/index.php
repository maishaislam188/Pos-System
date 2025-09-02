<?php include('includes/header.php');

$productCount = countTableRows('products');
$orderCount = countTableRows('orders');
$customerCount = countTableRows('customers');
$employeeCount = countTableRows('admins');

?>
<div class="container-fluid px-4 mx-3">
    <h1 class="">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    <div class="row g-3">

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm rounded-2 border-start border-4 border-primary bg-white p-3">
                <div class="card-body">
                    <h5 class="text-primary fw-bold mb-2">Total Products</h5>
                    <p class="fs-3 fw-semibold"><?= $productCount ?></p>
                </div>
                <div class="card-footer bg-white d-flex align-items-center justify-content-between border-0 px-0">
                    <a class="small text-primary stretched-link text-decoration-none" href="products.php">View Products</a>
                    <i class="fas fa-angle-right text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm rounded-2 border-start border-4 border-warning bg-white p-3">
                <div class="card-body">
                    <h5 class="text-warning fw-bold mb-2">Total Orders</h5>
                    <p class="fs-3 fw-semibold"><?= $orderCount ?></p>
                </div>
                <div class="card-footer bg-white d-flex align-items-center justify-content-between border-0 px-0">
                    <a class="small text-warning stretched-link  text-decoration-none" href="orders.php">View Orders</a>
                    <i class="fas fa-angle-right text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm rounded-2 border-start border-4 border-success bg-white p-3">
                <div class="card-body">
                    <h5 class="text-success fw-bold mb-2">Total Customers</h5>
                    <p class="fs-3 fw-semibold"><?= $customerCount ?></p>
                </div>
                <div class="card-footer bg-white d-flex align-items-center justify-content-between border-0 px-0">
                    <a class="small text-success stretched-link  text-decoration-none" href="customers.php">View Details</a>
                    <i class="fas fa-angle-right text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm rounded-2 border-start border-4 border-danger bg-white p-3">
                <div class="card-body">
                    <h5 class="text-danger fw-bold mb-2">Total Employees</h5>
                    <p class="fs-3 fw-semibold"><?= $employeeCount ?></p>
                </div>
                <div class="card-footer bg-white d-flex align-items-center justify-content-between border-0 px-0">
                    <a class="small text-danger stretched-link  text-decoration-none" href="admins.php">View Details</a>
                    <i class="fas fa-angle-right text-danger"></i>
                </div>
            </div>
        </div>

    </div>

    <?php
    $admins = getAll('admins');
    if (!$admins) {
        echo '<h4> Something went wrong! </h4>';
        return false;
    }
    if (mysqli_num_rows($admins) > 0) {

    ?>

        <br>
        <br>
        <div class="table-responsive">
            <h3 class="">Our Employees</h3>
            <br>
            <table class="table table-striped table-bordered text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $adminItem) : ?>
                        <tr>
                            <td> <?= $adminItem['id'] ?> </td>
                            <td> <?= $adminItem['name'] ?> </td>
                            <td> <?= $adminItem['email'] ?> </td>
                            <td> <?= $adminItem['phone'] ?> </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php
    } else {
    ?>

        <tr>
            <td colspan="4"> No record found! </td>
        </tr>
    <?php } ?>
</div>

<?php include('includes/footer.php'); ?>