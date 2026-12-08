<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP - Erlina Dwi Artika</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; background: #f4f6f9; color: #333; }
        header { background: #1e3a8a; color: white; padding: 15px 30px; }
        header h1 { margin: 0; font-size: 22px; }
        .layout { display: flex; min-height: calc(100vh - 110px); }
        nav { width: 220px; background: #1e293b; color: white; padding: 20px; }
        nav a { display: block; color: #cbd5e1; text-decoration: none; padding: 10px 12px; border-radius: 6px; margin-bottom: 6px; }
        nav a:hover { background: #334155; color: #fff; }
        main { flex: 1; padding: 25px 30px; background: white; margin: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.data-table th, table.data-table td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        table.data-table th { background: #f1f5f9; }
        .oop-form table { width: 100%; max-width: 650px; }
        .oop-form td { padding: 8px 4px; vertical-align: top; }
        .oop-form input[type="text"], .oop-form select, .oop-form textarea { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; }
        .btn-submit, .btn { background: #2563eb; color: white; border: none; padding: 8px 14px; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-danger { background: #dc2626; }
        .btn-warn { background: #d97706; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 6px; }
        .alert-success { background: #dcfce7; color: #166534; padding: 15px; border-radius: 6px; margin-bottom: 15px; }
        footer { background: #e2e8f0; text-align: center; padding: 12px; font-size: 13px; color: #475569; }
    </style>
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP OOP & Routing</h1>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
