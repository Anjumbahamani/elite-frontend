<?php
include "header.php"; // Database connection included here ($conn)

// --- Configuration ---
define('BANNER_UPLOAD_PATH', 'assets/imgs/banner/');
 $view = isset($_GET['view']) ? $_GET['view'] : 'banners';

// --- 1. Handle All Post Actions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // --- BANNER ACTIONS ---
    if (strpos($action, 'banner_') !== false) {
        if ($action == 'banner_add' || $action == 'banner_edit') {
            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
            $subSubtitle = mysqli_real_escape_string($conn, $_POST['sub_subtitle']); // New field
            $description = mysqli_real_escape_string($conn, $_POST['description']);
            $buttonText = mysqli_real_escape_string($conn, $_POST['button_text']);
            $buttonLink = mysqli_real_escape_string($conn, $_POST['button_link']);
            $sortOrder = (int)$_POST['sort_order'];
            
            // FIX: Retain existing image if no new file is uploaded
            $backgroundImage = $_POST['existing_image'] ?? ''; 

            if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] === UPLOAD_ERR_OK) {
                $fileName = time() . '_' . basename($_FILES['background_image']['name']);
                if (move_uploaded_file($_FILES['background_image']['tmp_name'], BANNER_UPLOAD_PATH . $fileName)) {
                    $backgroundImage = $fileName;
                }
            }

            if ($action == 'banner_add') {
                $sql = "INSERT INTO banners (title, subtitle, sub_subtitle, description, background_image, button_text, button_link, sort_order) 
                        VALUES ('$title', '$subtitle', '$subSubtitle', '$description', '$backgroundImage', '$buttonText', '$buttonLink', $sortOrder)";
            } else {
                $id = (int)$_POST['id'];
                $sql = "UPDATE banners SET title='$title', subtitle='$subtitle', sub_subtitle='$subSubtitle', description='$description', background_image='$backgroundImage', 
                        button_text='$buttonText', button_link='$buttonLink', sort_order=$sortOrder WHERE id=$id";
            }
            mysqli_query($conn, $sql);
        } elseif ($action == 'banner_delete') {
            $id = (int)$_POST['id'];
            mysqli_query($conn, "UPDATE banners SET deleted_at = NOW() WHERE id = $id");
        }
        header("Location: banner_crud.php?view=banners&success=1");
        
    }

    // --- SUBCATEGORY ACTIONS ---
    if (strpos($action, 'sub_') !== false) {
        if ($action == 'sub_add' || $action == 'sub_edit') {
            $name = mysqli_real_escape_string($conn, $_POST['name']);
            if ($action == 'sub_add') {
                mysqli_query($conn, "INSERT INTO sub_categories (name) VALUES ('$name')");
            } else {
                $id = (int)$_POST['id'];
                mysqli_query($conn, "UPDATE sub_categories SET name='$name' WHERE id=$id");
            }
        } elseif ($action == 'sub_delete') {
            $id = (int)$_POST['id'];
            mysqli_query($conn, "UPDATE sub_categories SET deleted_at = NOW() WHERE id = $id");
        } elseif ($action == 'sub_assign') {
            $sub_id = (int)$_POST['sub_id'];
            mysqli_query($conn, "UPDATE combo SET sub_category_id = NULL WHERE sub_category_id = $sub_id");
            if (!empty($_POST['product_ids'])) {
                foreach ($_POST['product_ids'] as $p_id) {
                    $p_id = (int)$p_id;
                    mysqli_query($conn, "UPDATE combo SET sub_category_id = $sub_id WHERE id = $p_id");
                }
            }
        }
        header("Location: banner_crud.php?view=subcategories&success=1");
        
    }

    // --- ORDER STATUS UPDATE ---
    if ($action == 'update_status') {
        $order_id = (int)$_POST['order_id'];
        $new_status = (int)$_POST['status'];
        mysqli_query($conn, "UPDATE orders SET status = $new_status WHERE id = $order_id");
        header("Location: banner_crud.php?view=orders&success=1");
        
    }
}

// --- 2. Data Fetching for Views & Popups ---
 $edit_data = null;
if (isset($_GET['edit_id'])) {
    $id = (int)$_GET['edit_id'];
    $table = ($view == 'banners') ? 'banners' : 'sub_categories';
    $edit_res = mysqli_query($conn, "SELECT * FROM $table WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($edit_res);
}

 $assign_sub = null;
if ($view == 'subcategories' && isset($_GET['assign_id'])) {
    $id = (int)$_GET['assign_id'];
    $assign_res = mysqli_query($conn, "SELECT * FROM sub_categories WHERE id=$id");
    $assign_sub = mysqli_fetch_assoc($assign_res);
}

// Popup 1: View Order Details (Joined with Users to get User Name)
 $order_details = null;
if (isset($_GET['details_id'])) {
    $oid = (int)$_GET['details_id'];
    $details_sql = "SELECT o.*, c.name as prod_name, c.description, u.user_name 
                    FROM orders o 
                    JOIN combo c ON o.combo_id = c.id 
                    LEFT JOIN users u ON o.user_id = u.id 
                    WHERE o.id = $oid";
    $order_details = mysqli_fetch_assoc(mysqli_query($conn, $details_sql));
}

// Popup 2: Address Details
 $address_details = null;
if (isset($_GET['address_id'])) {
    $oid = (int)$_GET['address_id'];

    $address_query = "
        SELECT 
            a.*, 
            u.user_name 
        FROM address a
        INNER JOIN orders o ON o.user_id = a.user_id
        LEFT JOIN users u ON u.id = o.user_id
        WHERE o.id = $oid
        LIMIT 1
    ";

    $address_res = mysqli_query($conn, $address_query);
    if ($address_res && mysqli_num_rows($address_res) > 0) {
        $address_details = mysqli_fetch_assoc($address_res);
    }
}
?>

<style>
    input { border:1px solid #000 !important; }
    .badge-ordered { background-color: #f8f9fa; color: #333; border: 1px solid #ccc; }
    .badge-dispatched { background-color: #e3f2fd; color: #0d6efd; border: 1px solid #0d6efd; }
    .badge-delivered { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #2e7d32; }
    .modal-backdrop-custom { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1050; }
    
    @media print {
        body * { visibility: hidden; }
        #printArea, #printArea * { visibility: visible; }
        #printArea { position: absolute; left: 0; top: 0; width: 100%; }
        .btn-print, .btn-close, .modal-footer { display: none !important; }
    }
</style>

<script>
function printPopup(divId) {
    var printContents = document.getElementById(divId).innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = "<div id='printArea'>" + printContents + "</div>";
    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload(); 
}
</script>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-2">
            <div class="list-group shadow-sm">
                <a href="https://eliteworldpro.com/admin/" class="list-group-item list-group-item-action"><i class="bi bi-arrow-left me-2"></i> Back to Admin</a>
                <a href="?view=banners" class="list-group-item list-group-item-action <?= $view == 'banners' ? 'active' : '' ?>"><i class="bi bi-image me-2"></i> Banners</a>
                <a href="?view=subcategories" class="list-group-item list-group-item-action <?= $view == 'subcategories' ? 'active' : '' ?>"><i class="bi bi-tags me-2"></i> Sub Categories</a>
                <a href="?view=orders" class="list-group-item list-group-item-action <?= $view == 'orders' ? 'active' : '' ?>"><i class="bi bi-cart me-2"></i> Orders</a>
            </div>
        </div>

        <div class="col-md-10">
            <?php if ($view == 'banners'): ?>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white"><h5><?= $edit_data ? 'Edit' : 'Add' ?> Banner</h5></div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="<?= $edit_data ? 'banner_edit' : 'banner_add' ?>">
                            <?php if($edit_data): ?>
                                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                                <input type="hidden" name="existing_image" value="<?= $edit_data['background_image'] ?>">
                            <?php endif; ?>
                            <div class="row">
                                <div class="col-md-4 mb-3"><label>Title</label><input type="text" name="title" class="form-control" value="<?= $edit_data['title'] ?? '' ?>" required></div>
                                <div class="col-md-4 mb-3"><label>Subtitle</label><input type="text" name="subtitle" class="form-control" value="<?= $edit_data['subtitle'] ?? '' ?>"></div>
                                <div class="col-md-4 mb-3"><label>Sub Subtitle</label><input type="text" name="sub_subtitle" class="form-control" value="<?= $edit_data['sub_subtitle'] ?? '' ?>"></div>
                                <div class="col-md-4 mb-3"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= $edit_data['sort_order'] ?? '0' ?>"></div>
                                <div class="col-md-6 mb-3"><label>Button Text</label><input type="text" name="button_text" class="form-control" value="<?= $edit_data['button_text'] ?? 'Get App' ?>"></div>
                                <div class="col-md-6 mb-3"><label>Button Link</label><input type="text" name="button_link" class="form-control" value="<?= $edit_data['button_link'] ?? '' ?>"></div>
                                <div class="col-md-12 mb-3">
                                    <label>Image (Leave blank to keep existing)</label>
                                    <input type="file" name="background_image" class="form-control">
                                    <?php if($edit_data && $edit_data['background_image']): ?>
                                        <img src="<?= BANNER_UPLOAD_PATH . $edit_data['background_image'] ?>" width="100" class="mt-2 border rounded">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary"><?= $edit_data ? 'Update' : 'Save' ?> Banner</button>
                            <?php if($edit_data): ?><a href="?view=banners" class="btn btn-secondary">Cancel</a><?php endif; ?>
                        </form>
                    </div>
                </div>
                <div class="table-responsive bg-white p-3 border rounded shadow-sm">
                    <table class="table table-striped align-middle">
                        <thead><tr><th>Img</th><th>Title</th><th>Sub Subtitle</th><th>Sort</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php 
                            $res = mysqli_query($conn, "SELECT * FROM banners WHERE deleted_at IS NULL ORDER BY sort_order ASC");
                            while($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><img src="<?= BANNER_UPLOAD_PATH . $row['background_image'] ?>" width="60" class="rounded"></td>
                                <td><?= $row['title'] ?></td>
                                <td><?= $row['sub_subtitle'] ?? '' ?></td>
                                <td><?= $row['sort_order'] ?></td>
                                <td>
                                    <a href="?view=banners&edit_id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white">Edit</a>
                                    <form method="POST" style="display:inline;"><input type="hidden" name="action" value="banner_delete"><input type="hidden" name="id" value="<?= $row['id'] ?>"><button type="submit" class="btn btn-sm btn-danger">Delete</button></form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($view == 'subcategories'): ?>
                <div class="row">
                    <div class="col-md-5">
                        <div class="card mb-4">
                            <div class="card-header bg-dark text-white"><h5><?= $edit_data ? 'Edit' : 'Add' ?> Sub Category</h5></div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="<?= $edit_data ? 'sub_edit' : 'sub_add' ?>">
                                    <?php if($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['id'] ?>"><?php endif; ?>
                                    <div class="mb-3"><label>Category Name</label><input type="text" name="name" class="form-control" value="<?= $edit_data['name'] ?? '' ?>" required></div>
                                    <button type="submit" class="btn btn-dark w-100">Save Category</button>
                                </form>
                            </div>
                        </div>
                        <?php if($assign_sub): ?>
                        <div class="card border-success shadow-sm">
                            <div class="card-header bg-success text-white">Assign to: <?= $assign_sub['name'] ?></div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="sub_assign">
                                    <input type="hidden" name="sub_id" value="<?= $assign_sub['id'] ?>">
                                    <div style="max-height: 300px; overflow-y: auto;" class="mb-3">
                                        <?php 
                                        $prods = mysqli_query($conn, "SELECT id, name, sub_category_id FROM combo WHERE deleted_at IS NULL");
                                        while($p = mysqli_fetch_assoc($prods)): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="product_ids[]" value="<?= $p['id'] ?>" <?= $p['sub_category_id'] == $assign_sub['id'] ? 'checked' : '' ?>>
                                            <label class="form-check-label"><?= $p['name'] ?></label>
                                        </div>
                                        <?php endwhile; ?>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100">Save Assignments</button>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-7">
                        <div class="table-responsive bg-white p-3 border rounded shadow-sm">
                            <table class="table table-hover">
                                <thead><tr><th>Name</th><th>Actions</th></tr></thead>
                                <tbody>
                                    <?php 
                                    $res = mysqli_query($conn, "SELECT * FROM sub_categories WHERE deleted_at IS NULL");
                                    while($row = mysqli_fetch_assoc($res)): ?>
                                    <tr>
                                        <td><strong><?= $row['name'] ?></strong></td>
                                        <td>
                                            <a href="?view=subcategories&assign_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-success">Assign</a>
                                            <a href="?view=subcategories&edit_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" style="display:inline;"><input type="hidden" name="action" value="sub_delete"><input type="hidden" name="id" value="<?= $row['id'] ?>"><button type="submit" class="btn btn-sm btn-outline-danger">Del</button></form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($view == 'orders'): ?>
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white"><h5>Admin Orders List</h5></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>SL No</th>
                                        <th>User ID</th>
                                        <th>User Name</th>
                                        <th>Phone No</th>
                                        <th>Order ID</th>
                                        <th>Product Name</th>
                                        <th>Total Amt</th>
                                        <th>Status</th>
                                        <th>Order Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $order_sql = "SELECT o.*, u.user_name, u.phone_number, c.name as product_name 
                                                 FROM orders o 
                                                 LEFT JOIN users u ON o.user_id = u.id 
                                                 LEFT JOIN combo c ON o.combo_id = c.id 
                                                 ORDER BY o.created_at DESC";
                                    $order_res = mysqli_query($conn, $order_sql);
                                    $sl = 1;
                                    while($order = mysqli_fetch_assoc($order_res)): 
                                        $st = (int)$order['status'];
                                        $st_labels = ["Ordered", "Dispatched", "Delivered"];
                                        $st_classes = ["badge-ordered", "badge-dispatched", "badge-delivered"];
                                    ?>
                                    <tr>
                                        <td><?= $sl++ ?></td>
                                        <td><?= $order['user_id'] ?></td>
                                        <td class="text-capitalize"><?= $order['user_name'] ?></td>
                                        <td><?= $order['phone_number'] ?></td>
                                        <td><strong><?= $order['id'] ?></strong></td>
                                        <td class="text-truncate" style="max-width: 150px;"><?= $order['product_name'] ?></td>
                                        <td class="fw-bold">₹<?= number_format($order['combo_price'], 2) ?></td>
                                        <td><span class="badge rounded-pill <?= $st_classes[$st] ?>"><?= $st_labels[$st] ?></span></td>
                                        <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                                        <td>
                                           <div class="btn-group gap-1">
    <a href="?view=orders&details_id=<?= $order['id'] ?>" class="btn btn-sm btn-primary">View</a>
    <a href="?view=orders&address_id=<?= $order['id'] ?>" class="btn btn-sm btn-info text-white">Address</a>
    
    <a href="view_invoice.php?order_id=<?= $order['id'] ?>" target="_blank" class="btn btn-sm btn-warning">View Invoice</a>
    
    <a href="invoice.php?order_id=<?= $order['id'] ?>" class="btn btn-sm btn-success">Send Invoice</a>
</div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php if($order_details): ?>
                <div class="modal-backdrop-custom"></div>
                <div class="modal fade show" style="display:block; z-index: 1060;" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content" id="orderInfoPopup">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">Order Item Details</h5>
                                <a href="?view=orders" class="btn-close btn-close-white"></a>
                            </div>
                            <div class="modal-body">
                                <h6>Order Summary</h6>
                                <table class="table table-bordered bg-light">
                                    <tr><th width="30%">User Name</th><td class="text-capitalize"><?= htmlspecialchars($order_details['user_name'] ?? 'N/A') ?></td></tr>
                                    <tr><th>Order ID</th><td><?= $order_details['id'] ?></td></tr>
                                    <tr><th>Order Date</th><td><?= date('m/d/Y, h:i:s A', strtotime($order_details['created_at'])) ?></td></tr>
                                    <tr><th>Order Status</th><td><?= $st_labels[(int)$order_details['status']] ?></td></tr>
                                    <tr><th>Total Amount</th><td>₹<?= number_format($order_details['combo_price'], 2) ?></td></tr>
                                </table>
                                <h6>Product Details</h6>
                                <table class="table table-bordered">
                                    <thead class="table-light"><tr><th>Product Name</th><th>Description</th></tr></thead>
                                    <tbody><tr>
                                        <td><?= $order_details['prod_name'] ?></td>
                                        <td><?= $order_details['description'] ?></td>
                                    </tr></tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning btn-print" onclick="printPopup('orderInfoPopup')">Print Details</button>
                                <a href="?view=orders" class="btn btn-secondary">Close</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($address_details): ?>
                <div class="modal-backdrop-custom"></div>
                <div class="modal fade show" style="display:block; z-index: 1060;" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content" id="addressInfoPopup">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">Order Address Details</h5>
                                <a href="?view=orders" class="btn-close btn-close-white"></a>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                     <tr><th width="30%">User Name</th><td class="text-capitalize"><?= htmlspecialchars($address_details['user_name'] ?? 'N/A') ?></td></tr>
                                    <tr><th>Address</th><td><?= htmlspecialchars($address_details['address']) ?></td></tr>
                                    <tr><th>Pincode</th><td><?= htmlspecialchars($address_details['pin_code']) ?></td></tr>
                                    <tr><th>Phone Number</th><td><?= htmlspecialchars($address_details['phone_number']) ?></td></tr>
                                    <tr><th>State ID</th><td><?= htmlspecialchars($address_details['state_id']) ?></td></tr>
                                    <tr><th>District ID</th><td><?= htmlspecialchars($address_details['district_id']) ?></td></tr>
                                    <tr><th>Address Type</th><td><?= htmlspecialchars($address_details['address_type'] == 1 ? 'Office' : 'Home') ?></td></tr>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning btn-print" onclick="printPopup('addressInfoPopup')">Print Details</button>
                                <a href="?view=orders" class="btn btn-secondary">Close</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>