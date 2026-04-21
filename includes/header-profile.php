<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo isset($page_title) ? $page_title : 'DoCa - Thú cưng thuần chủng'; ?></title>
    
    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="<?php echo $page_css; ?>">
    <?php endif; ?>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Poppins:wght@700&display=swap" rel="stylesheet" />
    
    <style>
        /* Khóa hiệu ứng "bóng nảy" (rubber-banding) kéo trang xuống khi cuộn chuột quá đà */
        html, body {
            overscroll-behavior-y: none;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>