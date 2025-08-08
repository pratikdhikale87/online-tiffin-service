<?php
require 'config/database.php';

// Fetch current user from the database
if (isset($_SESSION['user-id'])) {
    $id = filter_var($_SESSION['user-id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT avatar FROM users WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $avatar = mysqli_fetch_assoc($result);
}

// Check if the user is an admin
$userIsAdmin = isset($_SESSION['user_is_admin']) && $_SESSION['user_is_admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiffinary.com</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>css/style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <!-- Google Font Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,300&display=swap" rel="stylesheet">
</head>
<body>
    <nav>
        <div class="container nav__container">
            <a href="<?= ROOT_URL ?>index.php" class="nav__logo">Tiffinary</a>
            <ul class="nav__items">
                <li><a href="<?= ROOT_URL ?>index.php">Home</a></li>
                <li><a href="<?= ROOT_URL ?>about.php">About & Contacts</a></li>
                <li><a href="<?= ROOT_URL ?>services.php">Services</a></li>

                <?php if (isset($_SESSION['user-id'])): ?>
                    <li class="nav__profile">
                        <div class="avatar">
                            <img src="<?= ROOT_URL . 'images/' . $avatar['avatar'] ?>" alt="not found" width="100px" height="100px">
                            <ul>
                                <?php if ($userIsAdmin): ?>
                                    <li><a href="<?= ROOT_URL ?>admin/index.php">Admin Dashboard</a></li>
                                    <li><a href="../logout.php">Logout</a></li>
                                <?php else: ?>
                                    <li><a href="<?= ROOT_URL ?>user_index.php">User Dashboard</a></li>
                                    <li><a href="logout.php">Logout</a></li>
                                <?php endif; ?>
                               
                            </ul>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="<?= ROOT_URL ?>signin.php">Sign in</a></li>
                <?php endif; ?>
            </ul>

            <button id="open__nav-btn"><i class="uil uil-bars"></i></button>
            <button id="close__nav-btn"><i class="uil uil-times"></i></button>
        </div>
    </nav>
    <!-- ==========end of nav======= -->
