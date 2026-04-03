
<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>

<div class="login-card">
        <link rel="icon" type="image/png" href="<?= BASE_URL ?>uploads/<?= $companyInfo['image'] ?>">
<div class="min-card-content">
            <img src="<?= BASE_URL ?>uploads/<?= $companyInfo['image'] ?>" alt="Logo" style="width: 120px; height: 120px; border-radius: 50%; border: 5px solid rgba(255,255,255,0.2); object-fit: cover; margin-bottom: 15px;">
            <h1 style="margin: 0; font-size: 28px;"><?= $companyInfo['company_name'] ?></h1>
    <h2 class ="login_h">Admin Login</h2>
    
    
    <form action="/cool-air-native/admin/login/process" method="POST">
        <div class="form-group" style="text-align: left;">
            <label>Username</label>
            <input type="text" name="email" class="form-control" placeholder="Enter username" required>
        </div>
        
        <div class="form-group" style="text-align: left;">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        
        <button type="submit" class="btn-login">Login</button>
    </form>
</div>


