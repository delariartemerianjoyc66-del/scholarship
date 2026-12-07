<?php
// Backward-compatible route for links from the previous version.
$query = http_build_query(array_filter(['id' => (int)($_GET['id'] ?? 0)]));
header('Location: application_form.php' . ($query ? '?' . $query : ''));
exit;
