<?php
$page_title = 'Add New Product';

ob_start();
?>
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add New Product</h4>
                <p class="card-description">Create a new product in the system</p>
                <form action="index.php?action=store" method="post" class="forms-sample">
                    <div class="form-group">
                        <label for="name">Product Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter product name" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter product description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="price">Price (Rp)</label>
                        <input type="number" step="1" class="form-control" id="price" name="price" placeholder="Enter price in Rupiah" required>
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Create Product</button>
                    <a href="index.php" class="btn btn-light">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include dirname(__DIR__) . '/layout.php';
?>
