<?php
// Check if user is logged in and is admin
if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] != true || $_SESSION['user_role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f9fc;
        }
        .admin-sidebar {
            background: #0b2a3b;
            min-height: 100vh;
            padding: 1.5rem 0;
            color: #fff;
        }
        .admin-sidebar .brand {
            text-align: center;
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .admin-sidebar .brand i {
            color: #35b0a7;
            font-size: 2rem;
        }
        .admin-sidebar .brand h4 {
            margin-top: 0.5rem;
            font-weight: 700;
        }
        .admin-sidebar .nav-link {
            color: #eaf6fa;
            padding: 0.8rem 1.5rem;
            margin: 0.2rem 0.8rem;
            border-radius: 12px;
            transition: 0.3s;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(53, 176, 167, 0.2);
            color: #35b0a7;
        }
        .admin-sidebar .nav-link i {
            width: 25px;
            color: #7fc9c2;
        }
        .admin-sidebar .nav-link:hover i {
            color: #35b0a7;
        }
        .admin-content {
            padding: 2rem;
        }
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
            border-left: 4px solid #35b0a7;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .stat-card .icon {
            font-size: 2.5rem;
            color: #35b0a7;
        }
        .stat-card h3 {
            font-weight: 700;
            color: #0b2a3b;
        }
        .stat-card p {
            color: #1d4b5e;
            margin: 0;
        }
        .btn-primary-custom {
            background: #35b0a7;
            color: #0b2a3b;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary-custom:hover {
            background: #2a9d94;
            color: #0b2a3b;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(53, 176, 167, 0.3);
        }
        .btn-danger-custom {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-danger-custom:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        .table-custom {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .table-custom th {
            background: #0b2a3b;
            color: #fff;
            font-weight: 600;
            padding: 1rem;
        }
        .table-custom td {
            padding: 0.8rem 1rem;
            vertical-align: middle;
        }
        .badge-status {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }
        .badge-active {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
        }
        .badge-unread {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-read {
            background: #dbeafe;
            color: #1e40af;
        }
        .badge-replied {
            background: #d1fae5;
            color: #065f46;
        }
        @media (max-width: 768px) {
            .admin-sidebar {
                min-height: auto;
            }
        }
    </style>
</head>
<body>