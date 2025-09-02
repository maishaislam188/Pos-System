<?php 
require 'config/functions.php';

if (isset($_POST['loginBtn'])) {
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);

    if ($email != '' && $password != '') {
        $query = "SELECT * FROM admins WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $hashedPassword = $row['password'];

            if (!password_verify($password, $hashedPassword)) {
                redirect('index.php', 'Invalid Password!');
            }

            if ($row['is_ban'] == 1) {
                redirect('index.php', 'Your account is banned by admin!');
            }

            $_SESSION['loggedIn'] = true;
            $_SESSION['loggedInUser'] = [
                'user_id' => $row['id'],
                'name' => $row['name'],
                'email' => $row['email'],
                'phone' => $row['phone'],
            ];

            redirect('admin/index.php', 'Logged in successfully!');
        } else {
            // Email not found
            redirect('index.php', 'Invalid email address!');
        }
    } else {
        redirect('index.php', 'All fields are required!');
    }
} else {
    redirect('index.php', 'Something went wrong!');
}
?>
