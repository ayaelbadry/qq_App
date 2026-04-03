
<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?><h2>Edit Category</h2>

<form action="<?= BASE_URL ?>admin/categories/update" method="POST">
<input type="hidden" name="id" value="<?= $category['id'] ?>">

<input type="text" name="name" value="<?= $category['name'] ?>"><br>

<button type="submit" class="update_category">Update</button>
</form>