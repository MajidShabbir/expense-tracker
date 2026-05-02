<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?? 'Auth' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
        }
    </style>
</head>
<body>

    <?= $this->renderSection('content') ?>

</body>
</html>