<?php
require __DIR__ . '/php/db.php';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort = $_GET['sort'] ?? 'newest';
$products = [];
$loadError = '';

if (!in_array($category, categories(), true)) {
    $category = '';
}

$order = 'id DESC';
if ($sort === 'price_low') {
    $order = 'price ASC, id DESC';
} elseif ($sort === 'price_high') {
    $order = 'price DESC, id DESC';
} else {
    $sort = 'newest';
}

try {
    $sql = 'SELECT id, name, category, price, image FROM products WHERE 1=1';
    $parameters = [];
    if ($search !== '') {
        $sql .= ' AND name LIKE ?';
        $parameters[] = '%' . $search . '%';
    }
    if ($category !== '') {
        $sql .= ' AND category = ?';
        $parameters[] = $category;
    }
    $sql .= ' ORDER BY ' . $order;
    $statement = db()->prepare($sql);
    $statement->execute($parameters);
    $products = $statement->fetchAll();
} catch (PDOException $error) {
    $loadError = 'Database connection is not ready. Start MySQL and import database/lunara.sql.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Browse and search our collection of LUNARA jewelry and accessories.">
  <title>Products | LUNARA Jewelry & Accessories</title>
  <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/pages.css">
  <script src="js/main.js" defer></script>
</head>
<body>
  <div class="top-message">Little details make every day special <span>✦</span> Welcome to LUNARA</div>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="index.html" aria-label="Lunara home"><img src="images/logo.svg" alt="LUNARA Jewelry and Accessories logo"></a>
      <button class="menu-button" id="menuButton" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mainNavigation" type="button"><span></span><span></span><span></span></button>
      <nav class="main-nav" id="mainNavigation" aria-label="Main navigation">
        <a href="index.html">Home</a>
        <a href="products.php" class="current" aria-current="page">Products</a>
        <a href="categories.html">Categories</a>
        <a href="about.html">About Us</a>
        <a href="contact.html">Contact</a>
        <a class="nav-register" href="register.html">Sign Up <span>↗</span></a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-intro container"><div><p class="small-label">THE LUNARA EDIT</p><h1>Find your <em>favorite pieces.</em></h1><p>Explore our collection of bracelets, rings, earrings, necklaces and everyday accessories.</p></div><img src="images/jewelry-box.webp" alt="Gold ring in a jewelry box"></section>
    <section class="container section products-section">
      <div class="section-heading"><div><p class="small-label">OUR COLLECTION</p><h2>Shop the <em>Collection.</em></h2></div><p class="product-result-count"><?php echo count($products); ?> product(s) found</p></div>
      <form class="filter-form" action="products.php" method="get">
        <div class="field filter-search"><label for="productSearch">Search Products</label><input id="productSearch" type="search" name="search" maxlength="80" value="<?php echo h($search); ?>" placeholder="Search by product name..."></div>
        <div class="field"><label for="filterCategory">Category</label><select id="filterCategory" name="category"><option value="">All Categories</option><?php foreach (categories() as $option): ?><option value="<?php echo h($option); ?>" <?php echo $category === $option ? 'selected' : ''; ?>><?php echo h($option); ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="sortProducts">Sort By</label><select id="sortProducts" name="sort"><option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option><option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option><option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option></select></div>
        <button class="button button-dark" type="submit">Apply Filters ↗</button><a class="reset-link" href="products.php">Clear</a>
      </form>
      <?php if ($loadError !== ''): ?><div class="notice notice-error" role="alert"><?php echo h($loadError); ?></div><?php endif; ?>
      <?php if (count($products) === 0 && $loadError === ''): ?><div class="empty-results"><h3>No products found</h3><p>Try another name or category.</p><a class="button button-outline" href="products.php">Show All Products ↗</a></div><?php endif; ?>
      <div class="product-grid">
        <?php foreach ($products as $product): ?>
          <article class="product-card"><a class="product-photo" href="product-details.html?id=<?php echo (int) $product['id']; ?>"><img src="<?php echo h($product['image']); ?>" alt="<?php echo h($product['name']); ?>" loading="lazy"></a><div class="product-card-info"><p class="small-label"><?php echo h($product['category']); ?></p><h3><?php echo h($product['name']); ?></h3><div class="product-card-bottom"><strong>SAR <?php echo number_format((float) $product['price'], 2); ?></strong><a href="product-details.html?id=<?php echo (int) $product['id']; ?>">View Details ↗</a></div></div></article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>
  <footer class="site-footer">
    <div class="container footer-content">
      <div class="footer-brand"><a href="index.html" class="footer-logo">LUNARA <span>✦</span></a><p>Jewelry & Accessories</p><p>Little pieces that make your style shine.</p></div>
      <div class="footer-links"><h3>Quick Links</h3><a href="index.html">Home</a><a href="products.php">Products</a><a href="categories.html">Categories</a><a href="about.html">About Us</a></div>
      <div class="footer-links"><h3>Help & Information</h3><a href="contact.html">Contact Us</a><a href="register.html">Register</a><a href="dashboard.php">Product Dashboard</a><a href="https://www.pinterest.com/" target="_blank" rel="noopener noreferrer">Style Inspiration ↗</a></div>
      <div class="footer-message"><h3>Stay Inspired</h3><p>Explore our accessories and find ideas for your next look.</p><a href="contact.html" class="footer-contact">Get in touch ↗</a></div>
    </div>
    <div class="container footer-bottom"><p>© 2026 LUNARA. All rights reserved.</p><p>Made with care and a little sparkle ✦</p></div>
  </footer>
</body>
</html>
