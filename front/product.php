<?php
include "header.php"; // $conn already exists

// Define image prefix
$imagePrefix = 'https://eliteworldpro.com/roys-backend-api/public/storage/';

$product_id = 0;
if (isset($_GET['id'])) {
    $product_id = (int) $_GET['id'];
}

if ($product_id <= 0) {
    die("Invalid product");
}

// 1. Fetch Product Main Details
$query = "SELECT * FROM combo WHERE id = $product_id AND deleted_at IS NULL";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found");
}

// 2. Fetch Images
  $imageQuery = "SELECT image 
               FROM combo_images 
               WHERE combo_id = $product_id 
               AND deleted_at IS NULL
               ORDER BY id ASC";

$imageResult = mysqli_query($conn, $imageQuery);
$productImages = [];
while ($imgRow = mysqli_fetch_assoc($imageResult)) {
    $productImages[] = $imgRow['image'];
}

// 3. Fetch Videos (From your second screenshot table)
$videoQuery = "SELECT video_url FROM combo_videos WHERE combo_id = $product_id AND deleted_at IS NULL";
$videoResult = mysqli_query($conn, $videoQuery);
$productVideos = [];
while ($vidRow = mysqli_fetch_assoc($videoResult)) {
    $productVideos[] = $vidRow['video_url'];
}

// Combine all media into one array for the slider
$allMedia = [];
foreach ($productImages as $img) {
    $allMedia[] = ['type' => 'image', 'url' => $imagePrefix . $img];
}
foreach ($productVideos as $vid) {
    $allMedia[] = ['type' => 'video', 'url' => $imagePrefix . $vid];
}

// 4. Fetch Included Products
$comboProductsQuery = "
    SELECT cp.quantity, p.name AS product_name 
    FROM combo_products cp 
    LEFT JOIN products p ON cp.product_id = p.id 
    WHERE cp.combo_id = $product_id AND cp.deleted_at IS NULL AND p.deleted_at IS NULL
";
$comboProductsResult = mysqli_query($conn, $comboProductsQuery);
$comboProducts = [];
while ($row = mysqli_fetch_assoc($comboProductsResult)) {
    if (!empty($row['product_name'])) {
        $comboProducts[] = $row;
    }
}


  
?>

<style>
    /* Card View Styles */
    .product-media-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
        border: 1px solid #eee;
    }
    .carousel-item-container {
        height: 450px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fdfdfd;
    }
    .carousel-item-container img {
        max-height: 100%;
        width: auto;
        object-fit: contain;
    }
    .carousel-item-container video {
        width: 100%;
        height: 100%;
        background: #000;
    }
    .combo-table-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #eee;
    }
    .best-deal-badge {
        background: #ffc107;
        color: #000;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }
</style>

<main>
    <div class="breadcrumb__area breadcrumb-space overly theme-bg-heading-primary overflow-hidden">
        <div class="breadcrumb__background" data-background="https://eliteworldpro.com/assets/imgs/breadcrumb/Homeappliences.svg"></div>
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-12 text-center">
                    <h1 class="breadcrumb__title color-white title-animation"><?= htmlspecialchars($product['name']) ?></h1>
                </div>
            </div>
        </div>
    </div>

    <section class="support section-space section-bg-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="product-media-card">
                        <div id="productMediaCarousel" class="carousel slide" data-bs-ride="false">
                            <div class="carousel-inner">
                                <?php if (!empty($allMedia)): ?>
                                    <?php foreach ($allMedia as $index => $media): ?>
                                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                            <div class="carousel-item-container">
                                                <?php if ($media['type'] === 'image'): ?>
                                                    <img src="<?= htmlspecialchars($media['url']) ?>" alt="Product Image">
                                                <?php else: ?>
                                                    <video controls>
                                                        <source src="<?= htmlspecialchars($media['url']) ?>" type="video/mp4">
                                                    </video>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="carousel-item active">
                                        <div class="carousel-item-container">
                                            <img src="assets/imgs/no-image.jpg" alt="No image available">
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (count($allMedia) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#productMediaCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" style="filter: invert(1);"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#productMediaCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" style="filter: invert(1);"></span>
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="p-4 text-center">
                             <a href="https://eliteworldpro.com/shop/auths/user-register?redirectUrl=shop/combo/<?= (int)$product['id'] ?>" class="btn btn-primary1 w-100">Buy Now</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="combo-table-card shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h2 class="fw-bold mb-1"><?= htmlspecialchars($product['name']) ?></h2>
                                <p class="text-success fs-4 fw-bold mb-0">₹<?= number_format($product['price']) ?>/-</p>
                            </div>
                            <span class="best-deal-badge">Best Deal</span>
                        </div>

                        <hr>
                        
                        <h5 class="mb-3">Included Products</h5>
                        <?php if (!empty($comboProducts)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover border">
                                    <thead class="table-light">
                                        <tr>
                                            <th>SL No</th>
                                            <th>Product</th>
                                            <th class="text-center">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($comboProducts as $index => $item): ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                                <td class="text-center"><?= htmlspecialchars($item['quantity']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No products found in this combo.</p>
                        <?php endif; ?>

                        <div class="mt-4 p-3 bg-light rounded">
                            <p class="small text-muted mb-0"><?= htmlspecialchars(strip_tags($product['description'])) ?></p>
                        </div>
                        
                        <a href="https://eliteworldpro.com/shop/auths/user-register?redirectUrl=shop/combo/<?= (int)$product['id'] ?>" class="btn btn-primary1 w-100">
                            Buy Now
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

     
</main>

<?php include "footer.php"; ?>