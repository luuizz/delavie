<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>De La Vie</title>
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <meta property="og:image" content="og-share.png"/>
    <meta property="twitter:image" content="og-share.png"/>
    <link rel="stylesheet" href="https://use.typekit.net/pci6wyq.css">

    <!--  Preload  -->
    <link href="assets/images/banners/banner-hero.webp" rel="preload" as="image">
</head>
<body id="home">

<header>
    <div class="container">
        <a href="#home" title="De La Vie" class="logo">
            <img src="assets/images/logos/logo-header.svg" alt="Logotipo do De La Vie">
        </a>

        <nav>
            <?php include 'inc/data/links-header.php'; ?>
            <button class="btn-menu hamburger hamburger--elastic" type="button">
              <span class="hamburger-box">
                  <span class="hamburger-inner"></span>
              </span>
            </button>
        </nav>
    </div>

    <div class="aside-menu">
        <?php include 'inc/data/links-header.php'; ?>
    </div>
</header>