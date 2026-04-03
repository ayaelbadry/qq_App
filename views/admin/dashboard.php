<div class="dashboard-header">
    <h2><i class="fas fa-tachometer-alt"></i> DASHBOARD</h2>
</div>

<div class="cards-container">
    <div class="card sky-blue">
        <div class="card-body">
            <div class="card-info">
                <h3>Air Conditioners</h3>
                <p><?= $productACCount ?></p>
            </div>
            <i class="fas fa-snowflake icon"></i>
        </div>
    </div>

    <div class="card emerald">
        <div class="card-body">
            <div class="card-info">
                <h3>Water Filters</h3>
                <p><?= $productWaterFilterCount ?></p>
            </div>
            <i class="fas fa-tint icon"></i>
        </div>
    </div>

    <div class="card orange">
        <div class="card-body">
            <div class="card-info">
                <h3>Categories</h3>
                <p><?= $categoriesCount ?></p>
            </div>
            <i class="fas fa-layer-group icon"></i>
        </div>
    </div>

    <div class="card purple">
        <div class="card-body">
            <div class="card-info">
                <h3>Employees</h3>
                <p><?= $employeesCount ?></p>
            </div>
            <i class="fas fa-users icon"></i>
        </div>
    </div>
    <div class="card red">
        <div class="card-body">
            <div class="card-info">
                <h3>Projects</h3>
                <p><?= $projectsCount ?></p>
            </div>
            <i class="fas fa-project-diagram icon"></i>
        </div>
    </div>
</div>
<div class="dashboard-tables">
    <div class="table-card">
        <div class="table-header">
            <h3><i class="fas fa-box-open"></i> Latest Products</h3>
            <a href="<?= BASE_URL ?>admin/products" class="btn-view-all">View All</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Type</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($getLatestProducts as $product): ?>
                <tr>
                    <td><?= $product['name'] ?></td>
                    <td>
                        <?php if($product['type'] == 'ac'): ?>
                            <i class="fas fa-snowflake" style="color: #36b9cc;"></i>
                        <?php else: ?>
                            <i class="fas fa-tint" style="color: #1cc88a;"></i>
                        <?php endif; ?>
                        <?= $product['type'] ?>
                    </td>
                    <td><?= $product['inStock'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3><i class="fas fa-project-diagram"></i> Latest Projects</h3>
            <a href="<?= BASE_URL ?>admin/projects" class="btn-view-all">View All</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($getLatestProjects as $project): ?>
                <tr>
                    <td><?= $project['name'] ?></td>
                    <td><?= $project['location'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>