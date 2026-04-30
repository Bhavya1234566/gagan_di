<?php

$con = mysqli_connect('localhost', 'root', '', 'crime_report');

if (!$con) {
    die('Could not connect: ' . mysqli_connect_error());
}
?>