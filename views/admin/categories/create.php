<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Create Category</h2>
<?php if (isset($_GET['error'])): ?>
    <div style="color: red; background: #fee; padding: 10px; border: 1px solid red; margin-bottom: 15px;">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>
<form action="<?= BASE_URL ?>admin/categories/store" method="POST">
<input type="text" name="name" placeholder="Name"><br>

<select name="type">
    <option value="ac">AC</option>
    <option value="water_filter">Water Filter</option>
</select>

<button type="submit" class="store_category">Save</button>
</form>