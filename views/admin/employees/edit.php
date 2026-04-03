<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Edit Employee</h2>

<form action="<?= BASE_URL ?>admin/employees/update" method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $employee['id'] ?>">

Name : <input type="text" name="name" value="<?= $employee['name'] ?>"><br>

<input type="text" name="position" value="<?= $employee['position'] ?>"><br>

<input type="file" name="image"><br>

<button type="submit" class="update_employee">Update</button>
</form>

<h3>Image</h3>

    <img src="<?= BASE_URL ?>uploads/<?= $employee['image'] ?>" width="100">
    <a class="delete_employee_image" href="<?= BASE_URL ?>admin/employees/delete-image?id=<?= $employee['id'] ?>"><i class="fa-solid fa-trash"></i></a>
