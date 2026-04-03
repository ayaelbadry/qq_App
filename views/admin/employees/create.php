<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Add New Employee</h2>

<form action="<?= BASE_URL ?>admin/employees/store" method="POST" enctype="multipart/form-data">
    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" placeholder="Name"><br>
    </div>
<div>
    <label for="position">Position:</label>
    <input type="text" name="position" placeholder="Position"><br>
</div>
<div>
    <label for="image">Image:</label>
<input type="file" name="image"><br>

</div>


<button type="submit" class="store_employee">Save</button>
</form>