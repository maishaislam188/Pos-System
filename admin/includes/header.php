<?php
require '../config/functions.php';
require 'authentication.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>EZInventory - Dashboard</title>
    <link rel="shortcut icon" href="../assets/images/favicon.ico" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="assets/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Add this CSS -->
    <style>
        .hover-effect:hover {
            background-color: #f1f5f9;
            color: #66A6DA !important;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }

        #layoutSidenav_nav {
            width: 250px;
            background-color: #ffffff;
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.08);
        }

        #layoutSidenav_nav .sb-sidenav-menu {
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e0 transparent;
        }

        #layoutSidenav_nav .sb-sidenav-menu::-webkit-scrollbar {
            width: 6px;
        }

        #layoutSidenav_nav .sb-sidenav-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        #layoutSidenav_nav .sb-sidenav-menu::-webkit-scrollbar-thumb {
            background-color: #cbd5e0;
            border-radius: 8px;
        }

        .sb-sidenav-menu .nav-link {
            color: #495057;
            font-size: 0.9rem;
            padding: 10px 20px;
            transition: all 0.2s ease-in-out;
            border-radius: 4px;
        }

        .sb-sidenav-menu .nav-link:hover {
            background-color: #f1f3f5;
            color: #0d6efd;
        }

        .sb-sidenav-menu .nav .nav-link {
            font-size: 0.85rem;
            padding: 6px 32px;
            color: #6c757d;
        }

        .sb-sidenav-menu .nav .nav-link:hover {
            color: #0d6efd;
            background-color: #f8f9fa;
            border-radius: 4px;
        }

        #layoutSidenav_content {
            padding-left: 250px;
            padding: 20px;
        }

        @media (max-width: 768px) {
            #layoutSidenav_content {
                padding-left: 0;
            }
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <?php include('navbar.php');  ?>
    <div id="layoutSidenav">
        <?php include('sidebar.php'); ?>
        <div id="layoutSidenav_content">
            <main>