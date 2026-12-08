<?php
Auth::requireLogin();
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
if ($id > 0) {
    $db->delete("artikel", "WHERE id=" . $id);
}
header("Location: /Lab10Web/artikel/index");
exit;
?>
