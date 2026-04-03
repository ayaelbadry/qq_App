<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Employees</h2>

<a href="<?= BASE_URL ?>admin/employees/create" class="add_employee">Add Employee</a>
<div class="employee_table_container">
<table  class="employee_table">
<tr>
    <th>Name</th>
    <th>Position</th>
    <th>Image</th>
    <th>Projects</th>
    <th>Actions</th>
</tr>

<?php foreach ($employees as $employee): ?>
<tr>
    <td><?= $employee['name'] ?></td>
    <td><?= $employee['position'] ?></td>
    <td>
        <img src="<?= BASE_URL ?>uploads/<?= $employee['image'] ?>" width="60">
    </td>
    <td style="max-width: 200px; cursor: pointer;" 
    onclick="showFullDesc(<?= htmlspecialchars(json_encode($employee['project_names'])) ?>)">
    
    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #007bff;">
       <?php if(!empty($employee['project_names'])): ?>
        <?php foreach(explode(', ', $employee['project_names']) as $project_name): ?>
            <span class="badge badge-info"><?= $project_name ?></span><br>
        <?php endforeach; ?>
        <?php else: ?>
            No projects assigned
        <?php endif; ?>
    </div>
    <small style="color: #999;">Click to read more...</small>
</td>
   
    <td>
        <a class="edit_employee" href="<?= BASE_URL ?>admin/employees/edit?id=<?= $employee['id'] ?>">Edit</a>
        <a class="delete_employee" href="<?= BASE_URL ?>admin/employees/delete?id=<?= $employee['id'] ?>">Delete</a>
    </td>
   
    
</tr>
<?php endforeach; ?>

</table>
</div>