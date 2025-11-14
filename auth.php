<?php
session_start();
include 'conn.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['Username'] ?? '');
    $password = trim($_POST['Password'] ?? '');

    if (empty($username) || empty($password)) {
        echo "<script>alert('Please enter username and password'); window.location.href='login.php';</script>";
        exit;
    }

    $query = "SELECT * FROM login 
              WHERE USERNAME COLLATE SQL_Latin1_General_CP1_CI_AS = ? 
              AND PASSWORD COLLATE SQL_Latin1_General_CP1_CI_AS = ?";
    $params = array($username, $password);
    $stmt = sqlsrv_query($conn, $query, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        // ✅ Consistent lowercase session key
        $_SESSION['username'] = $row['USERNAME'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('Invalid username or password'); window.location.href='login.php';</script>";
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>
