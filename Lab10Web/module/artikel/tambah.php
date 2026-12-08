<?php
Auth::requireLogin();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db = new Database();
    $db->insert("artikel", [
        "judul" => $_POST["judul"] ?? "",
        "isi"   => $_POST["isi"] ?? ""
    ]);
    header("Location: /Lab10Web/artikel/index");
    exit;
}
?>
<h2>Tambah Artikel</h2>
<form method="post">
    <label>Judul Artikel</label>
    <input type="text" name="judul" required>
    <label>Isi Artikel</label>
    <textarea name="isi" rows="5" required></textarea>
    <br>
    <button type="submit">Simpan Artikel</button>
</form>
