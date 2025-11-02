<?php
// JazzCash credentials
$pp_merchantID = 'YOUR_MERCHANT_ID';
$pp_password = 'YOUR_PASSWORD';
$pp_return_url = 'https://yourdomain.com/callback.php';
$pp_amount = $_POST['amount']; // from form
$pp_txnRefNo = 'TXN' . time();
$pp_transactionType = 'MWALLET';
$pp_currency = 'PKR';
$pp_language = 'EN';

// generate secure hash
$pp_secureHash = hash_hmac('sha256', $pp_merchantID . $pp_txnRefNo . $pp_amount, $pp_password);

?>

<form method="POST" action="https://sandbox.jazzcash.com.pk/ApplicationAPI/API/2.0/Purchase/DoMWalletTransaction" id="jazzForm">
    <input type="hidden" name="pp_Amount" value="<?php echo $pp_amount * 100; ?>">
    <input type="hidden" name="pp_MerchantID" value="<?php echo $pp_merchantID; ?>">
    <input type="hidden" name="pp_TxnRefNo" value="<?php echo $pp_txnRefNo; ?>">
    <input type="hidden" name="pp_TxnCurrency" value="<?php echo $pp_currency; ?>">
    <input type="hidden" name="pp_TxnDateTime" value="<?php echo date('YmdHis'); ?>">
    <input type="hidden" name="pp_SecureHash" value="<?php echo $pp_secureHash; ?>">
    <input type="hidden" name="pp_Language" value="<?php echo $pp_language; ?>">
    <input type="hidden" name="pp_ReturnURL" value="<?php echo $pp_return_url; ?>">
</form>

<script>
    document.getElementById('jazzForm').submit();
</script>
<?php
// Get POST data from JazzCash
$status = $_POST['pp_ResponseCode'];
$amount = $_POST['pp_Amount'];
$txnRef = $_POST['pp_TxnRefNo'];

// check status
if($status == '000'){
    echo "<h1>Payment Successful!</h1>";
    echo "<p>Transaction Reference: $txnRef</p>";
    echo "<p>Amount Paid: " . ($amount/100) . " PKR</p>";
} else {
    echo "<h1>Payment Failed!</h1>";
    echo "<p>Transaction Reference: $txnRef</p>";
    echo "<p>Status Code: $status</p>";
}
?>
<?php
$host = "localhost";
$user = "root";      // your DB user
$pass = "";          // your DB password
$db   = "bigstore";  // create database named 'bigstore'

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>
<?php
include 'config.php';

// fetch products
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Big Store</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar, Search Bar, Hero Slider as before -->

<!-- FEATURED PRODUCTS -->
<section class="products-section">
    <h2>Featured Products</h2>
    <div class="product-grid">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-card">
            <img src="<?php echo $row['image']; ?>" alt="">
            <h3><?php echo $row['name']; ?></h3>
            <p>$<?php echo $row['price']; ?></p>
            <form method="POST" action="create_order.php">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="amount" value="<?php echo $row['price']; ?>">
                <button type="submit" class="btn-add">Pay with JazzCash</button>
            </form>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- Rest of the page: Payment Logos, Customer Reviews, Newsletter, Footer, Modals -->
<script src="script.js"></script>
</body>
</html>
<?php
include 'config.php';

$product_id = $_POST['product_id'];
$amount = $_POST['amount'];

// generate transaction reference
$txnRef = 'TXN'.time();

// insert order in database with status 'pending'
$stmt = $conn->prepare("INSERT INTO orders(product_id, quantity, total, txnRef, status) VALUES(?,?,?,?,?)");
$status = 'pending';
$quantity = 1;
$stmt->bind_param("iidsi", $product_id, $quantity, $amount, $txnRef, $status);
$stmt->execute();
$stmt->close();

// JazzCash credentials
$pp_merchantID = 'YOUR_MERCHANT_ID';
$pp_password = 'YOUR_PASSWORD';
$pp_return_url = 'https://yourdomain.com/callback.php';
$pp_transactionType = 'MWALLET';
$pp_currency = 'PKR';
$pp_language = 'EN';
$pp_secureHash = hash_hmac('sha256', $pp_merchantID . $txnRef . $amount, $pp_password);
?>

<form method="POST" action="https://sandbox.jazzcash.com.pk/ApplicationAPI/API/2.0/Purchase/DoMWalletTransaction" id="jazzForm">
    <input type="hidden" name="pp_Amount" value="<?php echo $amount*100; ?>">
    <input type="hidden" name="pp_MerchantID" value="<?php echo $pp_merchantID; ?>">
    <input type="hidden" name="pp_TxnRefNo" value="<?php echo $txnRef; ?>">
    <input type="hidden" name="pp_TxnCurrency" value="<?php echo $pp_currency; ?>">
    <input type="hidden" name="pp_TxnDateTime" value="<?php echo date('YmdHis'); ?>">
    <input type="hidden" name="pp_SecureHash" value="<?php echo $pp_secureHash; ?>">
    <input type="hidden" name="pp_Language" value="<?php echo $pp_language; ?>">
    <input type="hidden" name="pp_ReturnURL" value="<?php echo $pp_return_url; ?>">
</form>

<script>
    document.getElementById('jazzForm').submit();
</script>
<?php
include 'config.php';

$txnRef = $_POST['pp_TxnRefNo'];
$statusCode = $_POST['pp_ResponseCode'];
$amount = $_POST['pp_Amount'];

if($statusCode == '000'){
    // payment success
    $status = 'success';
} else {
    $status = 'failed';
}

// update order status
$stmt = $conn->prepare("UPDATE orders SET status=? WHERE txnRef=?");
$stmt->bind_param("ss", $status, $txnRef);
$stmt->execute();
$stmt->close();

if($status == 'success'){
    echo "<h1>Payment Successful!</h1>";
    echo "<p>Transaction: $txnRef</p>";
    echo "<p>Amount Paid: ".($amount/100)." PKR</p>";
}else{
    echo "<h1>Payment Failed!</h1>";
    echo "<p>Transaction: $txnRef</p>";
    echo "<p>Status Code: $statusCode</p>";
}
?>
BigStore/
│
├── index.php             (Dynamic product listing + cart)
├── cart.php              (View & manage shopping cart)
├── product.php           (Single product detail page + reviews)
├── checkout.php          (Finalize order + JazzCash payment)
├── admin/
│    ├── login.php        (Admin login)
│    ├── dashboard.php    (Manage products & orders)
│    └── add_product.php  (Add/edit products)
├── user/
│    ├── login.php        (User login)
│    ├── register.php     (User registration)
│    └── orders.php       (User order history)
├── config.php            (Database + site config)
├── create_order.php      (JazzCash order creation)
├── callback.php          (JazzCash callback)
├── style.css             (All styling)
├── script.js             (Navbar, cart, modals)
├── database.sql          (DB structure + sample data)
└── assets/
     ├── images/          (Product images)
     └── logos/           (Payment logos)
<?php
include 'config.php';

// fetch products
$products = $conn->query("SELECT * FROM products");

// handle add to cart
if(isset($_POST['add_to_cart'])){
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Big Store</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="products-section">
<h2>Products</h2>
<div class="product-grid">
<?php while($row = $products->fetch_assoc()): ?>
<div class="product-card">
    <img src="<?php echo $row['image']; ?>" alt="">
    <h3><?php echo $row['name']; ?></h3>
    <p>$<?php echo $row['price']; ?></p>
    <form method="POST">
        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit" name="add_to_cart" class="btn-add">Add to Cart</button>
    </form>
    <a href="product.php?id=<?php echo $row['id']; ?>">View Details</a>
</div>
<?php endwhile; ?>
</div>
</section>

<script src="script.js"></script>
</body>
</html>
<?php
include 'config.php';

// Handle remove item
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
}

// Fetch cart items
$cart_items = [];
$total = 0;
if(isset($_SESSION['cart'])){
    $ids = implode(',', array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while($row = $result->fetch_assoc()){
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>Your Cart</h2>
<table>
<tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th><th>Action</th></tr>
<?php foreach($cart_items as $item): ?>
<tr>
    <td><?php echo $item['name']; ?></td>
    <td><?php echo $item['quantity']; ?></td>
    <td>$<?php echo $item['price']; ?></td>
    <td>$<?php echo $item['subtotal']; ?></td>
    <td><a href="cart.php?remove=<?php echo $item['id']; ?>">Remove</a></td>
</tr>
<?php endforeach; ?>
<tr><td colspan="3">Total</td><td>$<?php echo $total; ?></td><td></td></tr>
</table>

<a href="checkout.php">Checkout with JazzCash</a>
</body>
</html>
<?php
include 'config.php';

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    header("Location: index.php");
    exit;
}

// Calculate total
$total = 0;
$ids = implode(',', array_keys($_SESSION['cart']));
$result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
$products = [];
while($row = $result->fetch_assoc()){
    $row['quantity'] = $_SESSION['cart'][$row['id']];
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $products[] = $row;
}

// Create order in DB
$user_id = 1; // Replace with logged-in user
$txnRef = 'TXN'.time();
$stmt = $conn->prepare("INSERT INTO orders(user_id, total, txnRef, status) VALUES(?,?,?,?)");
$status = 'pending';
$stmt->bind_param("idss",$user_id,$total,$txnRef,$status);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

// Save order items
foreach($products as $p){
    $stmt = $conn->prepare("INSERT INTO order_items(order_id, product_id, quantity) VALUES(?,?,?)");
    $stmt->bind_param("iii",$order_id,$p['id'],$p['quantity']);
    $stmt->execute();
    $stmt->close();
}

// JazzCash credentials
$pp_merchantID = 'YOUR_MERCHANT_ID';
$pp_password = 'YOUR_PASSWORD';
$pp_return_url = 'https://yourdomain.com/callback.php';
$pp_currency = 'PKR';
$pp_language = 'EN';
$pp_secureHash = hash_hmac('sha256', $pp_merchantID . $txnRef . $total, $pp_password);
?>

<form method="POST" action="https://sandbox.jazzcash.com.pk/ApplicationAPI/API/2.0/Purchase/DoMWalletTransaction" id="jazzForm">
<input type="hidden" name="pp_Amount" value="<?php echo $total*100; ?>">
<input type="hidden" name="pp_MerchantID" value="<?php echo $pp_merchantID; ?>">
<input type="hidden" name="pp_TxnRefNo" value="<?php echo $txnRef; ?>">
<input type="hidden" name="pp_TxnCurrency" value="<?php echo $pp_currency; ?>">
<input type="hidden" name="pp_TxnDateTime" value="<?php echo date('YmdHis'); ?>">
<input type="hidden" name="pp_SecureHash" value="<?php echo $pp_secureHash; ?>">
<input type="hidden" name="pp_Language" value="<?php echo $pp_language; ?>">
<input type="hidden" name="pp_ReturnURL" value="<?php echo $pp_return_url; ?>">
</form>
<script>document.getElementById('jazzForm').submit();</script>
<div class="navbar">
    <div class="logo">BigStore</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="cart.php">Cart <span id="cart-count">0</span></a>
        <a href="user/login.php">Login</a>
        <a href="user/register.php">Register</a>
        <a href="contact.php">Contact</a>
    </div>
    <div class="hamburger" onclick="toggleMenu()">&#9776;</div>
</div>
<?php
include 'config.php';

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

// Handle review submission
if(isset($_POST['submit_review'])){
    $user_id = 1; // Replace with logged-in user
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $stmt = $conn->prepare("INSERT INTO reviews(product_id,user_id,rating,comment) VALUES(?,?,?,?)");
    $stmt->bind_param("iiis",$id,$user_id,$rating,$comment);
    $stmt->execute();
    $stmt->close();
    header("Location: product.php?id=$id");
}

// Fetch reviews
$reviews = $conn->query("SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id=u.id WHERE r.product_id=$id ORDER BY r.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $product['name']; ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="product-detail">
    <img src="<?php echo $product['image']; ?>" alt="">
    <h2><?php echo $product['name']; ?></h2>
    <p>$<?php echo $product['price']; ?></p>

    <form method="POST" action="">
        <input type="number" name="quantity" value="1" min="1">
        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
        <button type="submit" name="add_to_cart" class="btn-add">Add to Cart</button>
    </form>

    <h3>Reviews</h3>
    <?php while($r = $reviews->fetch_assoc()): ?>
        <p><strong><?php echo $r['name']; ?></strong> (<?php echo $r['rating']; ?>★): <?php echo $r['comment']; ?></p>
    <?php endwhile; ?>

    <h3>Leave a Review</h3>
    <form method="POST">
        <input type="number" name="rating" min="1" max="5" placeholder="Rating 1-5" required>
        <textarea name="comment" placeholder="Comment" required></textarea>
        <button type="submit" name="submit_review">Submit</button>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>
<?php
include '../config.php';
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
    $stmt->bind_param("sss",$name,$email,$pass);
    $stmt->execute();
    $stmt->close();
    header("Location: login.php");
}
?>
<form method="POST">
    <h2>Register</h2>
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
</form>
<?php
include '../config.php';
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: ../index.php");
    } else {
        $error = "Invalid email or password";
    }
}
?>
<form method="POST">
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
    <?php if(isset($error)) echo "<p>$error</p>"; ?>
</form>
<?php
include '../config.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<h2>Your Orders</h2>
<table>
<tr><th>TxnRef</th><th>Total</th><th>Status</th><th>Date</th></tr>
<?php while($o = $orders->fetch_assoc()): ?>
<tr>
    <td><?php echo $o['txnRef']; ?></td>
    <td>$<?php echo $o['total']; ?></td>
    <td><?php echo $o['status']; ?></td>
    <td><?php echo $o['created_at']; ?></td>
</tr>
<?php endwhile; ?>
<?php
include '../config.php';
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Simple admin check
    if($email=='admin@store.com' && $password=='admin123'){
        $_SESSION['admin']=true;
        header("Location: dashboard.php");
    } else {
        $error="Invalid admin credentials";
    }
}
?>
<form method="POST">
<h2>Admin Login</h2>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
<?php if(isset($error)) echo "<p>$error</p>"; ?>
</form>
<?php
include '../config.php';
if(!isset($_SESSION['admin'])) header("Location: login.php");

// Fetch products & orders
$products = $conn->query("SELECT * FROM products");
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<h2>Admin Dashboard</h2>

<h3>Products</h3>
<table>
<tr><th>ID</th><th>Name</th><th>Price</th></tr>
<?php while($p=$products->fetch_assoc()): ?>
<tr>
<td><?php echo $p['id']; ?></td>
<td><?php echo $p['name']; ?></td>
<td>$<?php echo $p['price']; ?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>Orders</h3>
<table>
<tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Date</th></tr>
<?php while($o=$orders->fetch_assoc()): ?>
<tr>
<td><?php echo $o['id']; ?></td>
<td><?php echo $o['user_id']; ?></td>
<td>$<?php echo $o['total']; ?></td>
<td><?php echo $o['status']; ?></td>
<td><?php echo $o['created_at']; ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php
include 'config.php';

// Handle remove item
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// Fetch cart items
$cart_items = [];
$total = 0;
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    $ids = implode(',', array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while($row = $result->fetch_assoc()){
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="cart-container">
<h2>Your Shopping Cart</h2>

<?php if(empty($cart_items)): ?>
    <p>Your cart is empty. <a href="index.php">Go shopping</a></p>
<?php else: ?>
<table>
<tr>
    <th>Product</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>
<?php foreach($cart_items as $item): ?>
<tr>
    <td><?php echo $item['name']; ?></td>
    <td><?php echo $item['quantity']; ?></td>
    <td>$<?php echo $item['price']; ?></td>
    <td>$<?php echo $item['subtotal']; ?></td>
    <td><a href="cart.php?remove=<?php echo $item['id']; ?>" class="remove-btn">Remove</a></td>
</tr>
<?php endforeach; ?>
<tr>
    <td colspan="3"><strong>Total</strong></td>
    <td colspan="2"><strong>$<?php echo $total; ?></strong></td>
</tr>
</table>

<a href="checkout.php" class="checkout-btn">Checkout with JazzCash</a>
<?php endif; ?>
</div>

<script src="script.js"></script>
</body>
</html>
<?php
include 'config.php';

// Handle remove item
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// Handle quantity update
if(isset($_POST['update_cart'])){
    foreach($_POST['quantities'] as $product_id => $qty){
        if($qty <= 0){
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

// Fetch cart items
$cart_items = [];
$total = 0;
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    $ids = implode(',', array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while($row = $result->fetch_assoc()){
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="cart-container">
<h2>Your Shopping Cart</h2>

<?php if(empty($cart_items)): ?>
    <p>Your cart is empty. <a href="index.php">Go shopping</a></p>
<?php else: ?>
<form method="POST" action="">
<table>
<tr>
    <th>Product</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>
<?php foreach($cart_items as $item): ?>
<tr>
    <td><?php echo $item['name']; ?></td>
    <td>
        <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="0">
    </td>
    <td>$<?php echo $item['price']; ?></td>
    <td>$<?php echo $item['subtotal']; ?></td>
    <td><a href="cart.php?remove=<?php echo $item['id']; ?>" class="remove-btn">Remove</a></td>
</tr>
<?php endforeach; ?>
<tr>
    <td colspan="3"><strong>Total</strong></td>
    <td colspan="2"><strong>$<?php echo $total; ?></strong></td>
</tr>
</table>
<button type="submit" name="update_cart" class="checkout-btn">Update Cart</button>
</form>

<a href="checkout.php" class="checkout-btn" style="margin-top:10px;">Checkout with JazzCash</a>
<?php endif; ?>
</div>

<script src="script.js"></script>
</body>
</html>
