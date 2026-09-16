<?php
session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "haider_medical"
);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM medicines
     WHERE status = 'active'
     ORDER BY id DESC"
);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Haider Medical</title>

<link rel="stylesheet" href="assets/style.css">
</head>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f8fa;
    color: #222;
}

/* Navbar */
header {
    width: 100%;
    padding: 20px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.logo {
    font-size: 28px;
    font-weight: bold;
    color: #087f8c;
}

.logo span {
    color: #16a085;
}

nav {
    display: flex;
    gap: 25px;
}

nav a {
    text-decoration: none;
    color: #222;
    font-weight: bold;
}

nav a:hover {
    color: #16a085;
}

/* Hero */
.hero {
    min-height: 500px;
    padding: 80px 8%;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #dffaf5, #ffffff);
}

.hero h1 {
    font-size: 55px;
    color: #087f8c;
    margin-bottom: 20px;
}

.hero p {
    font-size: 20px;
    line-height: 1.7;
    margin-bottom: 30px;
}

.btn {
    display: inline-block;
    padding: 14px 28px;
    background: #16a085;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

/* Sections */
section {
    padding: 70px 8%;
}

section h2 {
    text-align: center;
    font-size: 38px;
    color: #087f8c;
    margin-bottom: 40px;
}

/* Products */
.products {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-8px);
}

.medicine-icon {
    text-align: center;
    font-size: 55px;
    margin-bottom: 15px;
}

.card h3 {
    margin-bottom: 10px;
}

.category {
    color: #16a085;
    font-weight: bold;
}

.card button,
.contact button {
    width: 100%;
    margin-top: 15px;
    padding: 13px;
    border: none;
    border-radius: 8px;
    background: #16a085;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

.card button:hover,
.contact button:hover {
    background: #087f8c;
}

/* Services */
.services {
    background: #e8f9f6;
}

.service-box {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.service-box div {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.service-box h3 {
    color: #087f8c;
    margin-bottom: 15px;
}

/* Contact */
.contact {
    background: white;
}

.contact form {
    max-width: 600px;
    margin: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.contact input,
.contact textarea {
    width: 100%;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 16px;
}

.contact textarea {
    height: 150px;
}

/* Footer */
footer {
    background: #087f8c;
    color: white;
    text-align: center;
    padding: 25px;
}

/* Mobile */
@media (max-width: 900px) {

    .products {
        grid-template-columns: repeat(2, 1fr);
    }

    .service-box {
        grid-template-columns: 1fr;
    }

    .hero h1 {
        font-size: 42px;
    }
}

@media (max-width: 600px) {

    header {
        padding: 18px 5%;
    }

    nav {
        display: none;
    }

    .hero {
        min-height: 400px;
        padding: 50px 5%;
    }

    .hero h1 {
        font-size: 35px;
    }

    section {
        padding: 50px 5%;
    }

    .products {
        grid-template-columns: 1fr;
    }
}
</style>
<body>

<header>

    <div class="logo">
        Haider <span>Medical</span>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="#medicines">Medicines</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
        <a href="login.php">Login</a>
    </nav>

</header>


<section class="hero">

    <div>

        <h1>Your Health, Our Priority</h1>

        <p>
            Quality healthcare products and medical essentials
            in one place.
        </p>

        <a href="#medicines" class="btn">
            Shop Medicines
        </a>

    </div>

</section>


<section id="medicines">

    <h2>Our Medicines</h2>

    <div class="products">

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <div class="card">

                <div class="medicine-icon">
                    💊
                </div>

                <h3>
                    <?php echo e($row['name']); ?>
                </h3>

                <p class="category">
                    <?php echo e($row['category']); ?>
                </p>

                <p>
                    <?php echo e($row['description']); ?>
                </p>

                <h3>
                    Rs. <?php echo e($row['price']); ?>
                </h3>

                <button
                    onclick="addCart('<?php echo e($row['name']); ?>')">
                    Add to Cart
                </button>

            </div>

        <?php } ?>

    </div>

</section>


<section id="services" class="services">

    <h2>Our Services</h2>

    <div class="service-box">

        <div>
            <h3>🚚 Fast Delivery</h3>
            <p>Quick delivery service.</p>
        </div>

        <div>
            <h3>💊 Quality Products</h3>
            <p>Healthcare products from trusted sources.</p>
        </div>

        <div>
            <h3>📞 Customer Support</h3>
            <p>Contact us for general assistance.</p>
        </div>

    </div>

</section>


<section id="contact" class="contact">

    <h2>Contact Us</h2>

    <form action="contact.php" method="POST">

        <input
            type="text"
            name="name"
            placeholder="Your Name"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Your Email"
            required
        >

        <textarea
            name="message"
            placeholder="Your Message"
            required
        ></textarea>

        <button type="submit">
            Send Message
        </button>

    </form>

</section>


<footer>

    <p>
        © 2026 Haider Medical. All Rights Reserved.
    </p>

</footer>


<script>

function addCart(name) {
    alert(name + " added to cart!");
}

</script>

</body>
</html>