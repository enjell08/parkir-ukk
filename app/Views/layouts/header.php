<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $title ?? 'Login - Sistem Parkir Nagoya Hill'; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body {
    background: #111111;
    font-family: 'Segoe UI', sans-serif;
    color: #f1f1f1;
}

/* SIDEBAR */
.sidebar {
    height: 100vh;
    background: #1a1a1a;
    position: fixed;
    width: 250px;
    padding-top: 20px;
    border-right: 1px solid #2a2a2a;
}

.sidebar h4 {
    color: #FFD700;
    text-align: center;
    font-weight: bold;
}

.sidebar hr {
    border-color: #333;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: #ccc;
    text-decoration: none;
    border-radius: 8px;
    margin: 5px 10px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #FFD700;
    color: #000;
    font-weight: 600;
}

.sidebar a.text-danger:hover {
    background: #ff0000;
    color: #fff;
}

/* CONTENT */
.content {
    margin-left: 250px;
    padding: 30px;
}

/* TOPBAR */
.topbar {
    background: #1e1e1e;
    padding: 15px 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(255,215,0,0.05);
    margin-bottom: 25px;
}

/* CARD */
.card {
    background: #1e1e1e;
    border: 1px solid #2a2a2a;
    border-radius: 15px;
    color: #fff;
}

/* TABLE */
.table {
    color: #f1f1f1;
}

.table thead {
    background: #FFD700;
    color: #000;
}

/* BUTTON GOLD */
.btn-gold {
    background: #FFD700;
    color: #000;
    font-weight: bold;
    border: none;
}

.btn-gold:hover {
    background: #ffcc00;
}

/* SCROLL */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-thumb {
    background: #444;
    border-radius: 10px;
}

</style>
</head>
<body>