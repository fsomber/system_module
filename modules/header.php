<?php
$currentPage = basename($_SERVER['PHP_SELF']); // get current page name
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jaramillo System</title>
    <link rel="stylesheet" href="<?php echo __DIR__ . '/../assets/style.css'; ?>">
    <style>
        /* Quick inline fallback if CSS doesn't load */
        body { font-family: Arial, sans-serif; margin:0; padding:0; background:#f9f9f9; }
        header { background:#333; color:white; padding:15px; }
        nav ul { list-style:none; display:flex; gap:20px; margin:0; padding:0; }
        nav ul li a { text-decoration:none; color:white; }
        nav ul li a.active { color:yellow; font-weight:bold; }
        main { padding:20px; }
        footer { background:#333; color:white; text-align:center; padding:10px; }
    </style>
</head>
<body>
    <header>
        <h1>Jaramillo System</h1>
        <nav>
            <ul>
                <li><a href="/tete/index.php" class="<?php echo ($currentPage=='index.php')?'active':''; ?>">Home</a></li>
                <li><a href="/tete/students.php" class="<?php echo ($currentPage=='students.php')?'active':''; ?>">Students</a></li>
                <li><a href="/tete/modules/data.php" class="<?php echo ($currentPage=='data.php')?'active':''; ?>">Data</a></li>
            </ul>
        </nav>
    </header>
    <main>
