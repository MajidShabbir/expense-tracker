<!DOCTYPE html>
<html>
<head>
    <title>Expense App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: #212529;
            color: white;
            padding: 15px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background: #495057;
        }

        .content {
            flex: 1;
            padding: 20px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>Expense App</h4>
    <hr>

    <a href="/dashboard">🏠 Dashboard</a>
    <a href="/expenses">💰 Expenses</a>
    <a href="/expenses/create">➕ Add Expense</a>
    <a href="/logout" class="text-danger">🚪 Logout</a>
</div>

<!-- MAIN CONTENT START -->
<div class="content">