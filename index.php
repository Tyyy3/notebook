<?php
require_once 'db.php';
require_once 'menu.php';
require_once 'viewer.php';

$action = $_GET['action'] ?? 'view';
$sort   = $_GET['sort'] ?? 'added';
$page   = max(1, (int)($_GET['page'] ?? 1));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Notebook</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Записная книжка</h1>

<?= getMenu(); ?>

<div class="content">
    <?php

    switch ($action) {

        case 'add':
            require_once 'add.php';
            echo getAddForm($pdo);
            break;

        case 'edit':
            require_once 'edit.php';
            echo getEditPage($pdo);
            break;

        case 'delete':
            require_once 'delete.php';
            echo getDeletePage($pdo);
            break;

        case 'view':
        default:
            echo getContactsTable($pdo, $sort, $page);
            break;
    }

    ?>
</div>

</body>
</html>
