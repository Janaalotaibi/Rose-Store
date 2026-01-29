<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['add_to_cart'])){

    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = 1;

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart';
    }else{

        $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

        if(mysqli_num_rows($check_wishlist_numbers) > 0){
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        }

        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
        $message[] = 'product added to cart';
    }

}

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE id = '$delete_id'") or die('query failed');
    header('location:wishlist.php');
}

if(isset($_GET['delete_all'])){
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
    header('location:wishlist.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>wishlist</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>your wishlist</h3>
    <p> <a href="home.php">home</a> / wishlist </p>
</section>

<section class="wishlist">

    <h1 style="text-align:center; margin:30px 0;">Products Added</h1>

    <table style="width:100%; max-width:1100px; margin:0 auto 30px; border-collapse:collapse;">

        <tr style="font-size:18px;background:#f5f5f5;">
            <th style="border:1px solid #40e777ff; padding:10px;">Image</th>
            <th style="border:1px solid #40e777ff; padding:10px;">Name</th>
            <th style="border:1px solid #40e777ff; padding:10px;">Price</th>
            <th style="border:1px solid #40e777ff; padding:10px;">Action</th>
            <th style="border:1px solid #40e777ff; padding:10px;">Remove</th>
        </tr>

        <?php
            $grand_total = 0;
            $select_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE user_id = '$user_id'")
            or die('query failed');

            if(mysqli_num_rows($select_wishlist) > 0){
                while($fetch_wishlist = mysqli_fetch_assoc($select_wishlist)){
        ?>
        <tr>
            <td style="font-size:16px; border:1px solid #ddd; padding:10px; text-align:center;">
                <img src="uploaded_img/<?php echo $fetch_wishlist['image']; ?>"
                     style="width:80px; height:80px; object-fit:cover;">
            </td>

            <td style="font-size:16px; border:1px solid #ddd; padding:10px; text-align:center;">
                <?php echo $fetch_wishlist['name']; ?>
            </td>

            <td style="font-size:16px;border:1px solid #ddd; padding:10px; text-align:center;">
                SAR <?php echo $fetch_wishlist['price']; ?>/-
            </td>

            <td style="font-size:18px;border:1px solid #ddd; padding:10px; text-align:center;">
                <form action="" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $fetch_wishlist['pid']; ?>">
                    <input type="hidden" name="product_name" value="<?php echo $fetch_wishlist['name']; ?>">
                    <input type="hidden" name="product_price" value="<?php echo $fetch_wishlist['price']; ?>">
                    <input type="hidden" name="product_image" value="<?php echo $fetch_wishlist['image']; ?>">

                    <input type="submit"
                           name="add_to_cart"
                           value="Add to Cart"
                           style="font-size:18px;padding:6px 12px; background:#8b5e3c; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                </form>
            </td>

            <td style="font-size:18px;border:1px solid #ddd; padding:10px; text-align:center;">
                <a href="wishlist.php?delete=<?php echo $fetch_wishlist['id']; ?>"
                   onclick="return confirm('delete this from wishlist?');"
                   style="color:red; text-decoration:none; font-weight:bold;">
                   X
                </a>
            </td>
        </tr>
        <?php
            $grand_total += $fetch_wishlist['price'];
                }
            }else{
                echo '<tr><td colspan="5" style="padding:20px; text-align:center;">Your wishlist is empty</td></tr>';
            }
        ?>
    </table>

    <!-- TOTAL -->
    <div style="max-width:1100px; margin:0 auto; text-align:right;">
        <p style="font-size:18px; margin-bottom:10px;">
            Grand Total :
            <strong>SAR <?php echo $grand_total; ?>/-</strong>
        </p>

        <a href="shop.php"
           style="font-size:18px; padding:8px 16px; background:#777; color:#fff; text-decoration:none; border-radius:4px;">
           Continue Shopping
        </a>

        <a href="wishlist.php?delete_all"
           onclick="return confirm('delete all from wishlist?');"
           style="font-size:18px; padding:8px 16px; background:#c0392b; color:#fff; text-decoration:none; border-radius:4px;
           <?php echo ($grand_total > 0)?'':'pointer-events:none; opacity:.5;' ?>">
           Delete All
        </a>
    </div>

</section>







<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>