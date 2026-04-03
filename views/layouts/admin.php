
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Cool Air | Admin Panel</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin/style.css">

    <link rel="icon" type="image/png" href="<?= BASE_URL ?>uploads/<?= $companyInfo['image'] ?>" >
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
</head>

<?php if (isset($_SESSION['admin'])): ?>
<body>
    
<div class="layout" >
    
    <div class="sidebar">
        <div class="admin-brand">
            <img    src="<?= BASE_URL ?>uploads/<?= $companyInfo['image'] ?>" alt="Logo"  class="current-logo" display="inline" style="width: 50px; height: 50px; border-radius: 50%; border: 2px solid rgba(255,255,255,0.2); object-fit: cover; margin-right: 10px;">
            <h3 display="inline">COOL AIR</h3>
        </div>
        <a href="<?= BASE_URL ?>admin/dashboard">Dashboard</a>
        <a href="<?= BASE_URL ?>admin/products">Products</a>
        <a href="<?= BASE_URL ?>admin/categories">Categories</a>
        <a href="<?= BASE_URL ?>admin/employees">Employees</a>
        <a href="<?= BASE_URL ?>admin/company-info">Company Info</a>
        <a href="<?= BASE_URL ?>admin/projects">Projects</a>
        <a href="">Orders</a>
        <a href="">Booking Services</a>
        <a href="">Testimonials</a>
        <a href="">Blog Posts</a>
        <a href="">Customers</a>
        <a href="">Contact Messages</a>
        <a href="<?= BASE_URL ?>admin/logout">Logout</a>
    </div>
    

    <div class="content">
        <nav class="top-navbar">
        <div class="search-bar">
            <form action="">
                <input type="text" placeholder="Search for...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
        
        <div class="nav-icons">
            <div class="icon-item">
                <i class="fas fa-bell"></i>
                <span class="badge">3+</span>
            </div>
            <div class="icon-item">
                <i class="fas fa-envelope"></i>
                <span class="badge">7</span>
            </div>
            <div class="user-profile">
                <span><?= $_SESSION['admin']['name'] ?></span>
                <img src="<?= BASE_URL ?>uploads/admin_avatar.jpg" alt="User">
            </div>
        </div>
    </nav>
        <?= $content ?>
    </div>
    
</div>
<script src="<?= BASE_URL ?>assets/js/admin.js"></script>
<div id="customModal" class="des_modal" >
    <div class="des_modal_content">
        <h3 style="border-bottom:1px solid #ddd; padding-bottom:10px;"> Description</h3>
        <div id="modalBody" class="mod_body"></div>
        <button onclick="closeModal()" class="close_btn">Close</button>
        <div style="clear:both;"></div>
    </div>
</div>
</body>

<?php else : ?>

<body class="login-body">
    <?= $content ?>
</body>


<?php endif ?>
</html>
