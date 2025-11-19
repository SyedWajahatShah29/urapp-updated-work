<?php 
    $meta_title = "Page Not Found | URApp Technologies";
    $meta_description = "Oops! The page you're looking for doesn't exist or may have been moved. Explore URApp Technologies to discover our app development, SEO, and digital solutions.";
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Meta Title -->
    <title><?= $meta_title ?></title>
    <meta property="og:title" content="<?= $meta_title ?>" />
    <meta property="og:description" content="<?= $meta_description ?>" />
    <!-- Meta Description -->
    <meta name="description" content="<?= $meta_description ?>" />

    <?php require('template/head.php')?>
    <link rel="stylesheet" href="/assets/css/all-styles.css" />
</head>

<body class="is-u-laundry cs story">
<?php require('template/header_black.php') ?>



<section class="story-wrapper">
        <div class="story-art">
            <img src="/assets/images/icons/draw-icon.svg" alt="art" width="2200" height="330">
        </div>
        <div class="container">
            <div class="story-content">
                <h1>404</h1>
                <p>
                    The page you are looking for doesn't exist.  
                </p>
                <a href="index" class="btn-home-cs">
                    Back to home
                </a>
            </div>
            <div class="story-modules">
                Kindly correct your urls!
            </div>

        </div>
    </section>

  

   
    <?php require('template/footer.php')?>
</body>
</html>