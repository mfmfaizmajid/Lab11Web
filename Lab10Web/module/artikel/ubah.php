<?php
Auth::requireLogin();
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db->update("artikel", [
        "judul" => $_POST["judul"] ?? "",
        "isi"   => $_POST["isi"] ?? ""
    ], "id=" . $id);
    header("Location: /Lab10Web/artikel/index");
    exit;
}
$data = $db->get("artikel", "id=" . $id);
?>
<h2>Ubah Artikel</h2>
<form method="post">
    <label>Judul Artikel</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($data['judul'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
    <label>Isi Artikel</label>
    <textarea name="isi" rows="5" required><?= htmlspecialchars($data['isi'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    <br>
    <button type="submit">Update Artikel</button>
</form>
