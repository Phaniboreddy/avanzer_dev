<?php
    $serverName = "localhost\SQLEXPRESS"; // e.g., localhost\SQLEXPRESS or just localhost for default instance
    $connectionOptions = array(
        "Database" => "avanzar_dev"
       
    );

    // Establishes the connection
    $conn = sqlsrv_connect($serverName, $connectionOptions);

    if ($conn === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {
        echo "Connection established successfully with Windows Authentication!";
    }

    // Perform database operations here

    sqlsrv_close($conn);
    ?>