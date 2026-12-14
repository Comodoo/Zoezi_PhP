<?php

$conn = mysqli_connect("localhost", "root", "", "school_bd");

if (!$conn) {
    echo "Connections error:" . mysqli_connect_error();
}


?>