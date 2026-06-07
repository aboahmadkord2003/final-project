<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? APP_NAME); ?></title>
    
    <!-- Font Awesome (local) -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    
    <!-- OverlayScrollbars CSS (local) -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/assets/adminlte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    
    <!-- AdminLTE CSS (local) - يحتوي على Bootstrap CSS داخله -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/assets/adminlte/css/adminlte.min.css">
    
    <!-- Google Font (يبقى CDN لأنه من Google) -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">