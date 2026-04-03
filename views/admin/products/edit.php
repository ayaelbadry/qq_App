<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Edit Product</h2>

<form action="<?= BASE_URL ?>admin/products/update" method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $product['id'] ?>">

Name: <?= $product['name'] ?><br>

<input type="text" name="price" value="<?= $product['price'] ?>"><br>
<input type="text" name="inStock" value="<?= $product['inStock'] ?>"><br>

<input type="file" name="images[]" multiple><br>

<button type="submit" class="update_product">Update</button>
</form>

<h3>Images</h3>
<?php foreach ($product['images'] as $img): ?>
    <img src="<?= BASE_URL ?>uploads/<?= $img['image'] ?>" width="100">
    <a class="delete_product_image" href="<?= BASE_URL ?>admin/products/delete-image?id=<?= $img['id'] ?>"><i class="fa-solid fa-trash"></i></a>
<?php endforeach; ?>