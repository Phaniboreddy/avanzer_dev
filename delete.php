<?php
session_start();
include 'conn.php'; // MSSQL connection

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prepare DELETE query
    $sql = "DELETE FROM login WHERE USER_ID = ?";

    $params = array($id);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die("<script>alert('Delete failed'); window.location.href='dashboard.php';</script>");
    }

    echo "<script>alert('Record deleted successfully'); window.location.href='dashboard.php';</script>";
} else {
    echo "<script>alert('Invalid Request'); window.location.href='dashboard.php';</script>";
}
?>
