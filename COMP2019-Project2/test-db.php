<?php
require "src/db.php";

try {
    connect();
    echo "Database connected successfully!";
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
}