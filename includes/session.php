<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== $required_role) {
    header("Location: ../login.php");
    exit();
}
