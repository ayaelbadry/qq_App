<?php

// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start(); 
?>
<h2>Portfolio</h2>

<a href="<?= BASE_URL ?>admin/projects/create" class="add_project">Add Project</a>
<div class="project_table_container">
<table border="1" class="project_table">
<tr>
    <th>Name</th>
    <th>Type</th>
    <th>Started </th>
    <th>Finished </th>
    <th>descriptions</th>
    <th>Applied By</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php foreach ($projects as $project): ?>
<tr>
    <td><?= $project['client_name'] ?></td>
    <td><?= $project['project_type'] ?></td>
    <td><?= $project['start_date'] ?></td>
    <td><?= $project['end_date'] ?></td>
    <td style="max-width: 200px; cursor: pointer;" 
    onclick="showFullDesc(<?= htmlspecialchars(json_encode($project['description'])) ?>)">
    
    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #007bff;">
        <?= $project['description'] ?>
    </div>
    <small style="color: #999;">Click to read more...</small>
</td>
    <td>
    <?php if(!empty($project['employees'])): ?>
        <?php foreach($project['employees'] as $emp): ?>
            <span class="badge badge-info"><?= $emp['name'] ?></span><br>
        <?php endforeach; ?>
    <?php else: ?>
        No employees assigned
    <?php endif; ?>
</td>
    
    <td><?= $project['status'] ?></td>
    
    <td>
        <a class="edit_project" href="<?= BASE_URL ?>admin/projects/edit?id=<?= $project['id'] ?>">Edit</a>
        <a class="delete_project" href="<?= BASE_URL ?>admin/projects/delete?id=<?= $project['id'] ?>">Delete</a>
    </td>
    
</tr>
<?php endforeach; ?>

</table>
</div>
