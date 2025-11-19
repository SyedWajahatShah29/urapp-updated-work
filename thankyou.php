<?php 
    $meta_title = "Thank You | URApp Technologies - We'll Be in Touch Soon";
    $meta_description = "Thank you for reaching out to URApp Technologies. Our team will contact you shortly to discuss your project and help bring your app idea to life.";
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
    <link rel="stylesheet" href="assets/css/all-styles.css" />
</head>

<body class="is-u-laundry cs story">
<?php require('template/header_black.php') ?>



<section class="story-wrapper">
        <div class="story-art">
            <img src="assets/images/icons/draw-icon.svg" alt="art" width="2200" height="330">
        </div>
        <div class="container">
            <div class="story-content">
                <h1>Thank you</h1>
                <p>
                Kindly check your inbox for our response. If it is not visible there, we recommend reviewing your spam or junk folder as well.
                </p>
                <a href="index" class="btn-home-cs">
                    Back to home
                </a>
            </div>
            <div class="story-modules">
                

            </div>

        </div>
    </section>

  

   
    <?php require('template/footer.php')?>
</body>
</html>