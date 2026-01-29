<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_POST['send'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $select_message = mysqli_query($conn, "SELECT * FROM `message` WHERE name = '$name' AND email = '$email' AND number = '$number' AND message = '$msg'") or die('query failed');

    if(mysqli_num_rows($select_message) > 0){
        $message[] = 'message sent already!';
    }else{
        mysqli_query($conn, "INSERT INTO `message`(user_id, name, email, number, message) VALUES('$user_id', '$name', '$email', '$number', '$msg')") or die('query failed');
        $message[] = 'message sent successfully!';
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>contact</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>contact us</h3>
    <p> <a href="home.php">home</a> / contact </p>
</section>



<section class="contact">

    <form action="" method="POST" id="contact-form" novalidate>
        <h3>send us message!</h3>

        <input type="text" name="name" placeholder="enter your name" class="box" required>

        <input type="email" name="email" class="box" placeholder="enter your email" required>
        <p class="error-msg"></p>

        <!-- number as TEXT (important for JS validation) -->
        <input type="text" name="number" class="box" placeholder="enter your number" required>
        <p class="error-msg"></p>

        <textarea name="message"  class="box" placeholder="enter your message" required cols="30" rows="10"></textarea>

        <input type="submit" value="send message" name="send" class="btn">
    </form>

</section>

<section class="faq" style="max-width:1000px; margin:60px auto; padding:20px; font-size:16px;">

    <h2 style="text-align:center; margin-bottom:30px; font-size:20px;">
        Frequently Asked Questions (FAQ)
    </h2>

    <ol style="margin-bottom:40px; line-height:1.8; font-size:16px;">

        <li>
            <strong>What types of flowers do you sell?</strong>
            <p style="font-size:16px;">
                We specialize in fresh roses and floral arrangements suitable for:
            </p>
            <ul style="margin-left:20px; list-style:disc; font-size:16px;">
                <li>Weddings</li>
                <li>Birthdays</li>
                <li>Anniversaries</li>
                <li>Special occasions</li>
            </ul>
        </li>

        <li>
            <strong>Do you deliver across Saudi Arabia?</strong>
            <p style="font-size:16px;">
                Yes, Rose Store provides delivery services to major cities including:
            </p>
            <ul style="margin-left:20px; list-style:circle; font-size:16px;">
                <li>Riyadh</li>
                <li>Jeddah</li>
                <li>Dammam</li>
                <li>Mecca</li>
            </ul>
        </li>

        <li>
            <strong>How can I place an order?</strong>
            <p style="font-size:16px;">
                You can place your order easily by following these steps:
            </p>
            <ul style="margin-left:20px; font-size:16px;">
                <li>Browse our products</li>
                <li>Add items to your cart</li>
                <li>Proceed to checkout</li>
                <li>Complete your payment</li>
            </ul>
        </li>

        <li>
            <strong>What payment methods are available?</strong>
            <p style="font-size:16px;">
                We currently support the following payment methods:
            </p>
            <ul style="margin-left:20px; font-size:16px;">
                <li>Cash on Delivery</li>
                <li>Credit Card</li>
                <li>Online Payment</li>
            </ul>
        </li>

        <li>
            <strong>How can I contact Rose Store?</strong>
            <p style="font-size:16px;">
                You can contact us using:
            </p>
            <ul style="margin-left:20px; font-size:16px;">
                <li>The contact form above</li>
                <li>Email support</li>
                <li>Customer service phone number</li>
            </ul>
        </li>

    </ol>

</section>






<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>