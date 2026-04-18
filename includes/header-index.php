<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($page_title) ? $page_title : 'DoCa - Thú cưng thuần chủng'; ?></title>
    
    <link rel="stylesheet" href="assets/css/navbar.css">
    
    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="<?php echo $page_css; ?>">
    <?php endif; ?>
</head>
<body>