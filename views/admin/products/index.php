<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>All Products</h2>

<a href="<?= BASE_URL ?>admin/products/create" class="add_product">Add Product</a>
<div class="product_table_container">

<table  cellpadding="10" class="product_table">
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Brand</th>
    <th>Description</th>
    <th>Category</th>
    <th>Image</th>
    <th>Actions</th>
</tr>

<?php foreach ($products as $p): ?>
<tr>
    <td><?= $p['name'] ?></td>
    <td><?= $p['price'] ?></td>
    <td><?= $p['inStock'] ?></td>
    <td><?= $p['brand'] ?></td>
    <td style="max-width: 200px; cursor: pointer;" 
    onclick="showFullDesc(<?= htmlspecialchars(json_encode($p['description'])) ?>)">
    
    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #007bff;">
        <?= $p['description'] ?>
    </div>
    <small style="color: #999;">Click to read more...</small>
</td>
    <td><?= $p['category']['name'] ?? '' ?></td>

    <td>
        <?php if (!empty($p['images'])): ?>
            <img src="/cool-air-native/uploads/<?= $p['images'][0]['image'] ?>" width="60">
        <?php endif; ?>
    </td>

    <td>
        <a class="edit_product" href="<?= BASE_URL ?>admin/products/edit?id=<?= $p['id'] ?>">Edit</a>
        <a class="delete_product" href="<?= BASE_URL ?>admin/products/delete?id=<?= $p['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>