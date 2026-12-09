<?php
$conn = mysqli_connect("localhost", "root", "", "smartfleet02");

if (!$conn) {
    die("DB Connection failed: " . mysqli_connect_error());
}
?>