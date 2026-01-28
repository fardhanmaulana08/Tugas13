<?php
$page_title = 'Product Details';

ob_start();
?>
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Product Details</h4>
                <p class="card-description">Detailed information about the product</p>
                <div class="row">
                    <div class="col-md-8">
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <td><strong>Product ID:</strong></td>
                                        <td><?php echo $product->id; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Name:</strong></td>
                                        <td><?php echo htmlspecialchars($product->name); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Description:</strong></td>
                                        <td><?php echo nl2br(htmlspecialchars($product->description)); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Price:</strong></td>
                                        <td><span class="text-success font-weight-bold">Rp<?php echo number_format($product->price, 0, ',', '.'); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Created At:</strong></td>
                                        <td><?php echo date('d F Y, H:i', strtotime($product->created_at)); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex flex-column">
                            <a href="index.php" class="btn btn-primary mb-2">
                                <i class="mdi mdi-arrow-left"></i> Back to Products
                            </a>
                            <a href="index.php?action=edit&id=<?php echo $product->id; ?>" class="btn btn-warning mb-2">
                                <i class="mdi mdi-pencil"></i> Edit Product
                            </a>
                            <a href="index.php?action=delete&id=<?php echo $product->id; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="mdi mdi-delete"></i> Delete Product
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layout.php';
?>
