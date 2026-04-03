<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Add New Project</h2>

<form action="<?= BASE_URL ?>admin/projects/store" method="POST" enctype="multipart/form-data">
    <div>
        <label for="client_name">Client Name:</label>
        <input type="text" name="client_name" placeholder="Client Name"><br>
    </div>
<div>
    <label for="project_type">Project Type:</label>
    <input type="text" name="project_type" placeholder="Project Type"><br>
</div>
<div>
    <label for="start_date">Start Date:</label>
    <input type="date" name="start_date"><br>
</div>
<div>
    <label for="end_date">End Date:</label>
    <input type="date" name="end_date"><br>
<div>
    <label for="description">Description:</label>   
    <textarea name="description" placeholder="Description"></textarea><br>  
</div> <br>
<div>          
    <label>Applied By (Select Employees):</label><br>
    <div class="employees-checkbox-list" style="border: 1px solid #ccc; padding: 5px; border-radius: 5px; max-height: 200px; overflow-y: auto; max-width: 200px; overflow-x: auto;">
        <?php foreach ($getAllEmployees as $employee): ?>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="employee_ids[]" value="<?= $employee['id'] ?>" id="emp_<?= $employee['id'] ?>">
                <label class="form-check-label" for="emp_<?= $employee['id'] ?>">
                    <?= $employee['name'] ?> (<?= $employee['position'] ?>)
                </label>
            </div>
        <?php endforeach; ?>
    </div>
</div><br>
<div>           
    <label for="image">Image:</label>
<input type="file" name="images[]" multiple><br>
<div>
    <label for="status">Status:</label>
    <select name="status">
        <option value="Completed">Completed</option>
        <option value="Delayed">Delayed</option>
        <option value="Running">Running</option>
    </select><br>
</div>

</div>


<button type="submit" class="store_project">Save</button>
</form>