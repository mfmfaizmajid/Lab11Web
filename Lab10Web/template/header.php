<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab10Web - Praktikum 11 Autentikasi & Sesi PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f6f9; color: #333; }
        header { background: #1e3a8a; color: #fff; padding: 15px 25px; }
        header h1 { margin: 0; font-size: 20px; }
        .container { display: flex; min-height: 80vh; }
        nav { width: 220px; background: #1f2937; padding: 20px; }
        nav a { display: block; color: #e5e7eb; text-decoration: none; padding: 10px 12px; border-radius: 5px; margin-bottom: 6px; }
        nav a:hover { background: #374151; }
        main { flex: 1; padding: 25px; background: #fff; margin: 20px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; max-width: 420px; padding: 8px; margin-top: 4px; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 15px; padding: 10px 18px; background: #1e3a8a; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.data th, table.data td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        table.data th { background: #f1f5f9; }
        footer { text-align: center; padding: 15px; background: #e5e7eb; font-size: 13px; color: #555; }
    </style>
</head>
<body>
<header>
    <h1>Sistem Informasi Artikel - Praktikum 11 (Mohamad Faiz Majid - 312510338)</h1>
</header>
<div class="container">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
