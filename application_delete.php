<?php
require_once 'db_connect.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $q = $conn->prepare("DELETE FROM applications WHERE id=?");
        $q->bind_param("i", $id); $q->execute();
        flash('success', 'Application deleted.');
    }
}
header("Location: applications.php");
exit;
