<?php
$page_title = 'Admin Dashboard - Product Management';
$total_products = count($products);
$total_value = 0;
foreach ($products as $product) {
    $total_value += $product['price'];
}
$avg_price = $total_products > 0 ? $total_value / $total_products : 0;
$recent_products = count(array_filter($products, function($p) { return strtotime($p['created_at']) > strtotime('-7 days'); }));
$premium_products = count(array_filter($products, function($p) { return $p['price'] > 100000; }));

ob_start();
?>

<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-header">
            <h3 class="page-title">
                <i class="mdi mdi-view-dashboard"></i>
                Product Management Dashboard
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<!-- Welcome Banner -->
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-2">Welcome back, Admin!</h4>
                        <p class="mb-0 opacity-75">Here's what's happening with your products today.</p>
                    </div>
                    <div class="col-md-4 text-right">
                        <a href="index.php?action=create" class="btn btn-light btn-lg">
                            <i class="mdi mdi-plus-circle"></i> Add New Product
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1"><?php echo $total_products; ?></h4>
                        <p class="card-subtitle text-muted mb-0">Total Products</p>
                    </div>
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="mdi mdi-package-variant text-white" style="font-size: 24px;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <small class="text-muted mt-1 d-block">+<?php echo $recent_products; ?> this week</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">Rp<?php echo number_format($total_value, 0, ',', '.'); ?></h4>
                        <p class="card-subtitle text-muted mb-0">Total Value</p>
                    </div>
                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="mdi mdi-cash-multiple text-white" style="font-size: 24px;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <small class="text-success mt-1 d-block">+15% from last month</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">Rp<?php echo number_format($avg_price, 0, ',', '.'); ?></h4>
                        <p class="card-subtitle text-muted mb-0">Average Price</p>
                    </div>
                    <div class="bg-info rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="mdi mdi-chart-line text-white" style="font-size: 24px;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-info" style="width: 60%"></div>
                    </div>
                    <small class="text-info mt-1 d-block">Market average</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1"><?php echo $premium_products; ?></h4>
                        <p class="card-subtitle text-muted mb-0">Premium Products</p>
                    </div>
                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="mdi mdi-star text-white" style="font-size: 24px;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-warning" style="width: 45%"></div>
                    </div>
                    <small class="text-warning mt-1 d-block">High-value items</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Row -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Quick Actions</h5>
                <div class="row">
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="index.php?action=create" class="btn btn-outline-primary btn-block d-flex align-items-center justify-content-center" style="height: 60px;">
                            <div class="text-center">
                                <i class="mdi mdi-plus-circle mdi-24px mb-1"></i>
                                <br>
                                <small>Add Product</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="index.php?action=index" class="btn btn-outline-info btn-block d-flex align-items-center justify-content-center" style="height: 60px;">
                            <div class="text-center">
                                <i class="mdi mdi-view-list mdi-24px mb-1"></i>
                                <br>
                                <small>View All</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <button class="btn btn-outline-success btn-block d-flex align-items-center justify-content-center" style="height: 60px;" onclick="window.print()">
                            <div class="text-center">
                                <i class="mdi mdi-printer mdi-24px mb-1"></i>
                                <br>
                                <small>Print Report</small>
                            </div>
                        </button>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <button class="btn btn-outline-secondary btn-block d-flex align-items-center justify-content-center" style="height: 60px;" onclick="exportToCSV()">
                            <div class="text-center">
                                <i class="mdi mdi-download mdi-24px mb-1"></i>
                                <br>
                                <small>Export CSV</small>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Product List</h4>
                    <a href="index.php?action=create" class="btn btn-primary">
                        <i class="mdi mdi-plus"></i> Add New Product
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th class="text-right">Price</th>
                                <th>Created At</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="mdi mdi-package-variant-closed mdi-48px"></i>
                                        <p class="mt-2">No products found. <a href="index.php?action=create">Create your first product</a></p>
                                    </div>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($product['description'], 0, 50) . (strlen($product['description']) > 50 ? '...' : '')); ?></td>
                                    <td class="text-right font-weight-bold text-success">Rp<?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                    <td><?php echo date('d M Y', strtotime($product['created_at'])); ?></td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="index.php?action=show&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-info" title="View">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            <a href="index.php?action=edit&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
                                            <a href="index.php?action=delete&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="mdi mdi-delete"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layout.php';
?>
