<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?? 'Expense App' ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>

        /* =========================
           GLOBAL
        ========================== */

        body{
            margin:0;
            background:#f4f6f9;
            font-family: Arial, sans-serif;
        }

        a{
            text-decoration:none;
        }

        /* =========================
           HEADER
        ========================== */

        .app-header{
            height:65px;
            background:linear-gradient(90deg,#141e30,#243b55);

            display:flex;
            align-items:center;
            justify-content:space-between;

            padding:0 25px;

            box-shadow:0 2px 10px rgba(0,0,0,0.2);
        }

        .header-title{
            color:white;
            font-size:22px;
            font-weight:bold;
        }

        .header-right{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .welcome-text{
            color:#d1d5db;
            font-size:14px;
        }

        /* =========================
           MAIN WRAPPER
        ========================== */

        .main-wrapper{
            display:flex;
            min-height:calc(100vh - 65px);
        }

        /* =========================
           SIDEBAR
        ========================== */

        .sidebar{
            width:240px;
            background:linear-gradient(180deg,#141e30,#243b55);
            color:white;

            padding:20px;

            box-shadow:2px 0 10px rgba(0,0,0,0.2);
        }

        .sidebar-title{
            text-align:center;
            font-size:24px;
            font-weight:bold;
            margin-bottom:30px;
        }

        .sidebar hr{
            border-color:rgba(255,255,255,0.1);
        }

        .sidebar a{
            color:#d1d5db;

            display:block;

            padding:12px 15px;

            margin-bottom:8px;

            border-radius:8px;

            transition:0.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.1);
            color:white;

            transform:translateX(5px);
        }

        /* =========================
           CONTENT
        ========================== */

        .content {
    flex: 1;

    display: flex;
    flex-direction: column;

    min-height: calc(100vh - 65px);
}

        /* =========================
           FOOTER
        ========================== */

        .app-footer{
            margin-top:auto;

            background:linear-gradient(90deg,#141e30,#243b55);

            padding:18px 25px;

            color:#d1d5db;

            display:flex;
            justify-content:space-between;
            align-items:center;

            border-top:1px solid rgba(255,255,255,0.1);
        }

        .app-footer a{
            color:#d1d5db;
            margin-left:15px;
            transition:0.3s;
        }

        .app-footer a:hover{
            color:white;
        }

    </style>

</head>

<body>

<!-- =========================
     HEADER
========================== -->

<div class="app-header">

    <div class="header-title">
        Dashboard
    </div>

    <div class="header-right">

        <div class="welcome-text">
            Welcome, <?= session()->get('name') ?>
        </div>

        <a href="/logout" class="btn btn-sm btn-light">
            Logout
        </a>

    </div>

</div>

<!-- =========================
     MAIN WRAPPER
========================== -->

<div class="main-wrapper">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="sidebar-title">
            💰 Expense App
        </div>

        <hr>

        <a href="/dashboard">
            🏠 Dashboard
        </a>

        <a href="/expenses">
            💵 Expenses
        </a>

        <a href="/expenses/create">
            ➕ Add Expense
        </a>

        <a href="/logout" class="text-danger">
            🚪 Logout
        </a>

    </div>

    <!-- CONTENT -->

    <div class="content">

        <!-- PAGE CONTENT -->

        <div class="flex-grow-1 p-4">

            <?= $this->renderSection('content') ?>

        </div>

        <!-- FOOTER -->

        <div class="app-footer">

            <div>
                © <?= date('Y') ?> Expense App
            </div>

            <div>

                <a href="#">
                    Privacy Policy
                </a>

                <a href="#">
                    Terms
                </a>

                <a href="#">
                    Support
                </a>

            </div>

        </div>

    </div>

</div>
<?= $this->renderSection('scripts') ?>
</body>
</html>
