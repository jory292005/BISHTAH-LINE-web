
<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Custom Abaya</title>

<link rel="stylesheet" href="style1.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Alyamama:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

<!-- ===== TOAST ===== -->
<div class="customer-custom-toast" id="customToast">
    <i class="fa-solid fa-circle-exclamation"></i>
    <span id="toastMsg"></span>
</div>

<input type="checkbox" id="menu-toggle">

<!-- ===== HEADER ===== -->
<header class="store-header">
    <div class="header-left">
        <a href="cartp.php" class="icon-btn"><i class="fa-solid fa-cart-shopping"></i></a>
        <a href="wishListp.php" class="icon-btn"><i class="fa-solid fa-heart"></i></a>
    </div>
    <div class="header-center">
        <h1>BISHTAH LINE</h1>
        <p>Episodes of Your Life</p>
    </div>
    <div class="header-right">
        <label for="menu-toggle" class="menu-icon">
            <i class="fa-solid fa-bars"></i>
        </label>
    </div>
</header>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <label for="menu-toggle" class="close-btn"><i class="fa-solid fa-xmark"></i></label>
    <div class="profile-section">
        <img src="userr.png" class="profile-img">
        <div class="username"><?php echo $_SESSION['first_name'] ?? 'Account'; ?></div>
    </div>
    <div class="sidebar-links">
        <hr><a href="homep.php">Home</a>
        <hr><a href="we.php">All Abayas</a>
        <hr><a href="customp.php">Custom Order</a>
        <hr><a href="order.php">My Order</a><hr>
    </div>
    <div class="logout-section">
        <a href="logout.php" class="logout-btn">Log Out</a>
    </div>
</div>

<label for="menu-toggle" class="overlay"></label>

<!-- ===== MAIN ===== -->
<main class="customer-custom-container">

    <section class="customer-custom-card">
        <h1 style="font-family:'Alyamama'; color:#23384d; margin-bottom:10px;">
            Design Your Custom Abaya ✨
        </h1>
        <p style="color:#666;">
            Choose your preferred style, color, and size to create a piece that fits your episode.
        </p>
    </section>

    <form class="customer-custom-card" id="customForm" action="submit_order.php" method="POST" enctype="multipart/form-data">

        <h2 style="font-size:1.2rem; margin-bottom:25px; color:#6F8497;">
            1. Choose a Style (Required)
        </h2>

        <div class="customer-custom-models-grid">

            <input type="radio" name="style" id="m1" class="customer-custom-model-radio" value="Bisht Style">
            <label class="customer-custom-model-card" for="m1">
                <img src="7.jpg.jpeg" alt="Bisht Style">
                <div style="font-weight:900;">Bisht Style</div>
            </label>

            <input type="radio" name="style" id="m2" class="customer-custom-model-radio" value="Cloché Style">
            <label class="customer-custom-model-card" for="m2">
                <img src="8.jpg.jpeg" alt="Cloché Style">
                <div style="font-weight:900;">Cloché Style</div>
            </label>

            <input type="radio" name="style" id="m3" class="customer-custom-model-radio" value="Quarter Cloché">
            <label class="customer-custom-model-card" for="m3">
                <img src="9.jpg.jpeg" alt="Quarter Cloché">
                <div style="font-weight:900;">Quarter Cloché</div>
            </label>

            <input type="radio" name="style" id="m4" class="customer-custom-model-radio" value="Classic Style">
            <label class="customer-custom-model-card" for="m4">
                <img src="6.jpg.jpeg" alt="Classic Style">
                <div style="font-weight:900;">Classic Style</div>
            </label>

        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:30px; margin-bottom:24px;">

            <div class="customer-custom-field">
                <label>Pick Your Abaya Color</label>
                <div class="customer-custom-color-picker">
                    <input type="color" name="color" value="#000000">
                    <span style="color:#888; font-size:0.9rem;">Click the circle to pick any color</span>
                </div>
            </div>

            <div class="customer-custom-field">
                <label>Select Size (Required)</label>
                <div class="customer-custom-size-selector">
                    <input type="radio" name="size" id="s52" class="customer-custom-size-radio" value="52">
                    <label class="customer-custom-size-label" for="s52">52</label>

                    <input type="radio" name="size" id="s54" class="customer-custom-size-radio" value="54">
                    <label class="customer-custom-size-label" for="s54">54</label>

                    <input type="radio" name="size" id="s56" class="customer-custom-size-radio" value="56">
                    <label class="customer-custom-size-label" for="s56">56</label>

                    <input type="radio" name="size" id="s58" class="customer-custom-size-radio" value="58">
                    <label class="customer-custom-size-label" for="s58">58</label>
                </div>
            </div>

        </div>

        <div class="customer-custom-field">
            <label>Upload Your Sketch (Optional)</label>
            <input type="file" name="image" accept="image/*" class="customer-custom-file-input">
        </div>

        <button type="submit" class="customer-custom-btn-submit">Submit Custom Request</button>

    </form>

</main>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-links">
            <a href="https://www.instagram.com/bishtah_line" target="_blank">
                <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="contactp.php">Contact us</a>
        </div>
        <p class="copyright">© 2026 All rights reserved</p>
    </div>
</footer>

<a href="#top" class="back-to-top">↑</a>

<script>
let toastTimer = null;

function showToast(msg) {
    const toast = document.getElementById('customToast');
    const span  = document.getElementById('toastMsg');
    span.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 3500);
}

document.getElementById('customForm').addEventListener('submit', function(e) {

    const styleSelected = document.querySelector('input[name="style"]:checked');
    const sizeSelected  = document.querySelector('input[name="size"]:checked');

    if (!styleSelected) {
        e.preventDefault();
        showToast('Please choose a style first');
        return;
    }

    if (!sizeSelected) {
        e.preventDefault();
        showToast('Please select a size');
        return;
    }

});
</script>

</body>
</html>
