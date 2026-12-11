<?php
require_once "db.php";

$id = (int)$_POST['id'];

$conn->query("
    UPDATE managers
    SET is_approved = -1
    WHERE id = $id
");
