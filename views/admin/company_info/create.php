<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Add Company Info</h2>

<form action="<?= BASE_URL ?>admin/company-info/store" method="POST" enctype="multipart/form-data">
<div>
        <label for="company_name">Company Name:</label>
        <input type="text" name="company_name" placeholder="Company Name"><br>
    </div>
<div>
    <label for="vision">Vision:</label>
    <input type="text" name="vision" placeholder="Vision"><br>
</div>
<div>
    <label for="established_date">Established Date:</label>
    <input type="date" name="established_date"><br>
</div>
<div>
    <label for="location">Location:</label>
    <input type="text" name="location" placeholder="Location"><br>
</div>
<div>
    <label for="email">Email:</label>
    <input type="email" name="email" placeholder="Email"><br>
</div>
<div>
    <label for="phone">Phone:</label>
    <input type="text" name="phone" placeholder="Phone"><br>
</div>
<div>
    <label for="image">Image:</label>
    <input type="file" name="image"><br>
   
</div> <br>

</div><br>
<div>           
    <label for="image">Image:</label>
<input type="file" name="images[]" multiple><br>


</div>


<button type="submit" class="store_company_info">Save</button>

</form>