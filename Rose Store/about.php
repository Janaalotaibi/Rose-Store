<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>about us</h3>
    <p> <a href="home.php">home</a> / about </p>
</section>

<table style="width:100%; max-width:1100px; margin:40px auto; border-collapse:collapse;">
    <tr>
        <td style="width:50%; padding:25px; vertical-align:top; border:1px solid #ddd;">
            <h3 style="font-size:24px; margin-bottom:15px;">Why Choose Us?</h3>
            <p style="font-size:16px;line-height:1.6; color:#555; margin-bottom:20px;">
                At Rose Store, we believe flowers express emotions better than words.
                We provide fresh, elegant, and carefully selected roses for every occasion.
            </p>
            <a href="shop.php"
               style="display:inline-block; padding:10px 20px; background:#8b5e3c; color:#fff; text-decoration:none; border-radius:5px;">
               Shop Now
            </a>
        </td>

        <td style="width:50%; padding:25px; vertical-align:top; border:1px solid #ddd;">
            <h3 style="font-size:24px; margin-bottom:15px;">What We Provide?</h3>
            <p style="font-size:16px;line-height:1.6; color:#555; margin-bottom:20px;">
                We offer a wide range of roses, bouquets, and floral arrangements
                perfect for gifts, weddings, celebrations, and special moments.
            </p>
            <a href="contact.php"
               style="display:inline-block; padding:10px 20px; background:#8b5e3c; color:#fff; text-decoration:none; border-radius:5px;">
               Contact Us
            </a>
        </td>
    </tr>
</table>


<table style="width:100%; max-width:1100px; margin:40px auto; border-collapse:collapse;">
    <tr>
        <td style="width:100%; padding:25px; vertical-align:top; border:1px solid #ddd;">
            <h3 style="font-size:24px; margin-bottom:15px;">Who We Are?</h3>
            <p style="font-size:16px; line-height:1.6; color:#555; margin-bottom:20px;">
                Rose Store is a trusted floral shop dedicated to delivering premium-quality
                flowers with excellent service. Customer satisfaction is always our priority.
            </p>
            <a href="#reviews"
               style="display:inline-block; padding:10px 20px; background:#8b5e3c; color:#fff; text-decoration:none; border-radius:5px;">
               Client Reviews
            </a>
        </td>
    </tr>
</table>


<section class="reviews" id="reviews">

    <h1 class="title">client's reviews</h1>

    <div class="box-container">

        <div class="box">
            <img src="images/profile.png" alt="">
            <p>The roses arrived in perfect condition, and the fragrance is amazing. Highly recommend for special occasions.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>USER 1</h3>
        </div>

        <div class="box">
            <img src="images/profile.png" alt="">
            <p>Beautiful bouquet, fresh and vibrant. Perfect for gifting.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>USER 2</h3>
        </div>

        <div class="box">
            <img src="images/profile.png" alt="">
            <p>A wide variety of bouquets, beautifully arranged. Great for decorating my home and office.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>USER 3</h3>
        </div>

        <div class="box">
            <img src="images/profile.png" alt="">
            <p>Excellent customer service and fast delivery. The pink roses were exactly as pictured.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>USER 4</h3>
        </div>

        <div class="box">
            <img src="images/profile.png" alt="">
            <p>Love the seasonal collections! Each bouquet feels unique and thoughtfully curated.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>USER 5</h3>
        </div>

        <div class="box">
            <img src="images/profile.png" alt="">
            <p>High-quality flowers and long-lasting freshness. Perfect choice for all flower lovers.</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>USER 6</h3>
        </div>

    </div>

</section>











<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>