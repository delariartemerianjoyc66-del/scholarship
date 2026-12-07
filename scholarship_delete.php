<?php
require_once 'db_connect.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $c = $conn->prepare("SELECT COUNT(*) c FROM applications WHERE scholarship_id=?");
    $c->bind_param("i", $id); $c->execute();
    if ($c->get_result()->fetch_assoc()['c'] > 0) {
        flash('danger', 'This program has applications. Delete them first, or set the program to Closed instead.');
    } else {
        $q = $conn->prepare("DELETE FROM scholarships WHERE id=?");
        $q->bind_param("i", $id); $q->execute();
        flash('success', 'Program deleted.');
    }
}
header("Location: scholarships.php");
exit;
