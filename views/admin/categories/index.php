<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Categories</h2>

<a href="<?= BASE_URL ?>admin/categories/create" class="add_category">Add Category</a>
<div class="category_table_container">
<table  class="category_table">
<tr>
    <th>Name</th>
    <th>Type</th>
    <th>Actions</th>
</tr>

<?php foreach ($categories as $cat): ?>
<tr>
    <td><?= $cat['name'] ?></td>
    <td><?= $cat['type'] ?></td>
    <td>
        <a class="edit_category" href="<?= BASE_URL ?>admin/categories/edit?id=<?= $cat['id'] ?>">Edit</a>
        <a class="delete_category" href="<?= BASE_URL ?>admin/categories/delete?id=<?= $cat['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>