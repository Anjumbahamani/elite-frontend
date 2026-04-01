<?php
include "header.php"; // $conn already exists

// Define the base URL for images
$imagePrefix = 'https://eliteworldpro.com/roys-backend-api/public/storage/';

/* ================================
   1. Get CATEGORY ID from URL
================================ */
$category_id = 0;
if (!empty($_SERVER['QUERY_STRING'])) {
    // If URL is like category.php?12, this gets 12
    $category_id = (int) $_SERVER['QUERY_STRING'];
}

/* ================================
   2. Fetch Main Category Details
================================ */
$categoryQuery = "SELECT * FROM combo_category WHERE id = $category_id AND deleted_at IS NULL";
$categoryResult = mysqli_query($conn, $categoryQuery);
$category = mysqli_fetch_assoc($categoryResult);

if (!$category) { die("Category not found"); }

/* ================================
   3. Fetch Subcategories for Tabs (CORRECTED)
================================ */
// We use 'combo' table here because that is what contains the combo_category_id
$subCatQuery = "
    SELECT DISTINCT sc.id, sc.name 
    FROM sub_categories sc
    INNER JOIN combo c ON sc.id = c.sub_category_id
    WHERE c.combo_category_id = $category_id 
      AND sc.deleted_at IS NULL
    ORDER BY sc.name ASC
";

// DEBUG: Uncomment the line below if tabs still don't show to check the SQL logic
// echo "";

$subCategories = mysqli_query($conn, $subCatQuery);

/* ================================
   4. Fetch All Products (Combos) and their Images
================================ */
$productQuery = "SELECT * FROM combo WHERE combo_category_id = $category_id AND deleted_at IS NULL ORDER BY id DESC";
$productResult = mysqli_query($conn, $productQuery);

$allProducts = [];
$productIds = [];
while ($row = mysqli_fetch_assoc($productResult)) {
    $allProducts[] = $row;
    $productIds[] = $row['id'];
}

// Fetch images from combo_images table
$productImages = [];
if (!empty($productIds)) {
    $idsString = implode(',', $productIds);
    $imageQuery = "
        SELECT combo_id, image 
        FROM combo_images 
        WHERE deleted_at IS NULL AND combo_id IN ($idsString)
        ORDER BY id ASC
    ";
    $imageResult = mysqli_query($conn, $imageQuery);
    while ($imgRow = mysqli_fetch_assoc($imageResult)) {
        if (!isset($productImages[$imgRow['combo_id']])) {
            $productImages[$imgRow['combo_id']] = $imgRow['image'];
        }
    }
}

/**
 * Product Card Render Function
 */
function renderProductCard($item, $productImages, $imagePrefix) {
    $displayImg = 'assets/imgs/no-image.jpg';
    
    if (isset($productImages[$item['id']])) {
        $dbImage = $productImages[$item['id']];
    } elseif (!empty($item['image']) && $item['image'] !== 'NULL') {
        $dbImage = $item['image'];
    } else {
        $dbImage = null;
    }

    if ($dbImage) {
        $displayImg = (filter_var($dbImage, FILTER_VALIDATE_URL)) ? $dbImage : $imagePrefix . $dbImage;
    }
    ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="product-card">
            <div class="product-image">
                <img src="<?= htmlspecialchars($displayImg) ?>" alt="<?= htmlspecialchars($item['name'] ?? 'Product') ?>" loading="lazy">
            </div>
            <div class="product-content">
                <h4 class="product-title"><?= htmlspecialchars($item['name'] ?? '') ?></h4>
                <p class="product-desc"><?= htmlspecialchars(substr(strip_tags($item['description'] ?? ''), 0, 80)) ?>...</p>
                <a href="https://eliteworldpro.com/product.php?id=<?= $item['id'] ?>" class="product-btn">View Details </a>
            </div>
        </div>
    </div>
    <?php
}

$image_file = !empty($category['image_url']) ? $category['image_url'] : 'default.jpg';
$cat_image  = "https://eliteworldpro.com/roys-backend-api/public/storage/" . $image_file;
?>

<style>
.nav-pills .nav-link { color: #1e293b; background: #fff; border: 1px solid #e2e8f0; border-radius: 50px; padding: 10px 25px; margin: 5px; font-weight: 500; transition: 0.3s; }
.nav-pills .nav-link.active { background: linear-gradient(135deg, #2563eb, #1d4ed8) !important; color: #fff !important; box-shadow: 0 4px 15px rgba(37,99,235,0.3); }
.products-section { padding: 60px 0; background: #f7f9fc; }
.product-card { background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); height: 100%; transition: 0.3s; }
.product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12); }
.product-image img { width: 100%; height: 240px; object-fit: cover; }
.product-content { padding: 25px; }
.product-title { font-size: 18px; font-weight: 600; margin-bottom: 10px; color: #1e293b; }
.product-btn { display: inline-block; padding: 8px 20px; background: #2563eb; color: #fff; border-radius: 50px; text-decoration: none; font-weight: 500; }
</style>

<main>
    <div class="breadcrumb__area breadcrumb-space overly theme-bg-heading-primary overflow-hidden">
        <div class="breadcrumb__background" data-background="https://eliteworldpro.com/assets/imgs/breadcrumb/Homeappliences.svg"></div>
        <div class="container">
          <div class="row align-items-center justify-content-between">
            <div class="col-12">
              <div class="breadcrumb__content text-center">
                <h1 class="breadcrumb__title color-white title-animation">
                  <?= htmlspecialchars($category['name']) ?>
                </h1>
                <div class="breadcrumb__menu d-inline-flex justify-content-center">
                  <nav>
                    <ul>
                      <li>
                        <span>
                          <a href="index.php">
                            Home
                          </a>
                        </span>
                      </li>
                      <li class="active"><span><?= htmlspecialchars($category['name']) ?></span></li>
                    </ul>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>

    <section class="products-section">
        <div class="container">
            <ul class="nav nav-pills justify-content-center mb-5" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-all" type="button">All</button>
                </li>
                <?php 
                if (mysqli_num_rows($subCategories) > 0):
                    mysqli_data_seek($subCategories, 0);
                    while($sub = mysqli_fetch_assoc($subCategories)): ?>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-<?= $sub['id'] ?>" type="button">
                            <?= htmlspecialchars($sub['name']) ?>
                        </button>
                    </li>
                    <?php endwhile; 
                endif; ?>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="tab-all">
                    <div class="row">
                        <?php foreach($allProducts as $product) { renderProductCard($product, $productImages, $imagePrefix); } ?>
                    </div>
                </div>

                <?php 
                if (mysqli_num_rows($subCategories) > 0):
                    mysqli_data_seek($subCategories, 0);
                    while($sub = mysqli_fetch_assoc($subCategories)): ?>
                    <div class="tab-pane fade" id="tab-<?= $sub['id'] ?>">
                        <div class="row">
                            <?php 
                            foreach($allProducts as $product) {
                                if($product['sub_category_id'] == $sub['id']) { 
                                    renderProductCard($product, $productImages, $imagePrefix); 
                                }
                            } ?>
                        </div>
                    </div>
                    <?php endwhile; 
                endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include "footer.php"; ?>