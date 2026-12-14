<?php
session_start();
require __DIR__ . '/php/db.php';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf'];
$images = [];
foreach (glob(__DIR__ . '/images/products/*.svg') as $file) {
    $images[] = 'images/products/' . basename($file);
}

$emptyProduct = [
    'id' => 0,
    'name' => '',
    'category' => 'Bracelets',
    'price' => '',
    'description' => '',
    'image' => $images[0] ?? '',
    'material' => '',
    'color' => '',
    'size' => ''
];

$form = $emptyProduct;
$editMode = false;
$errorMessage = '';
$products = [];
$recentMessages = [];
$productCount = 0;
$customerCount = 0;
$messageCount = 0;
$search = trim($_GET['search'] ?? '');
$successMessage = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

try {
    $connection = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if (!hash_equals($token, $_POST['csrf'] ?? '')) {
            $errorMessage = 'Please refresh the page and try again.';
        } elseif ($action === 'delete') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id && $id > 0) {
                $statement = $connection->prepare('DELETE FROM products WHERE id = ?');
                $statement->execute([$id]);
                $_SESSION['success'] = 'Product deleted successfully.';
                header('Location: dashboard.php');
                exit;
            }
            $errorMessage = 'Invalid product number.';
        } elseif ($action === 'save') {
            $form = [
                'id' => (int) ($_POST['id'] ?? 0),
                'name' => trim($_POST['name'] ?? ''),
                'category' => trim($_POST['category'] ?? ''),
                'price' => trim($_POST['price'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'image' => trim($_POST['image'] ?? ''),
                'material' => trim($_POST['material'] ?? ''),
                'color' => trim($_POST['color'] ?? ''),
                'size' => trim($_POST['size'] ?? '')
            ];
            $editMode = $form['id'] > 0;

            if ($form['name'] === '' || strlen($form['name']) > 120 || $form['description'] === '' || strlen($form['description']) > 2000 || !in_array($form['category'], categories(), true) || !is_numeric($form['price']) || (float) $form['price'] <= 0 || (float) $form['price'] > 9999.99 || !in_array($form['image'], $images, true) || $form['material'] === '' || strlen($form['material']) > 100 || $form['color'] === '' || strlen($form['color']) > 60 || $form['size'] === '' || strlen($form['size']) > 50) {
                $errorMessage = 'Please complete all product fields with valid values.';
            } else {
                $values = [$form['name'], $form['description'], $form['category'], $form['price'], $form['image'], $form['material'], $form['color'], $form['size']];
                if ($editMode) {
                    $statement = $connection->prepare('UPDATE products SET name = ?, description = ?, category = ?, price = ?, image = ?, material = ?, color = ?, size = ? WHERE id = ?');
                    $values[] = $form['id'];
                    $statement->execute($values);
                    $_SESSION['success'] = 'Product updated successfully.';
                } else {
                    $statement = $connection->prepare('INSERT INTO products (name, description, category, price, image, material, color, size) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                    $statement->execute($values);
                    $_SESSION['success'] = 'Product added successfully.';
                }
                header('Location: dashboard.php');
                exit;
            }
        }
    } elseif (isset($_GET['edit'])) {
        $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
        if ($editId && $editId > 0) {
            $statement = $connection->prepare('SELECT * FROM products WHERE id = ?');
            $statement->execute([$editId]);
            $found = $statement->fetch();
            if ($found) {
                $form = $found;
                $editMode = true;
            } else {
                $errorMessage = 'Product not found.';
            }
        }
    }

    $productCount = (int) $connection->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $customerCount = (int) $connection->query('SELECT COUNT(*) FROM customers')->fetchColumn();
    $messageCount = (int) $connection->query('SELECT COUNT(*) FROM messages')->fetchColumn();
    $recentMessages = $connection->query('SELECT full_name, subject, created_at FROM messages ORDER BY id DESC LIMIT 5')->fetchAll();

    $statement = $connection->prepare('SELECT id, name, category, price, image FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY id DESC');
    $statement->execute(['%' . $search . '%', '%' . $search . '%']);
    $products = $statement->fetchAll();
} catch (PDOException $databaseError) {
    $errorMessage = 'Cannot connect to MySQL. Start XAMPP and import database/lunara.sql. Check php/db.php settings.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="LUNARA local student project dashboard for managing accessories.">
  <title>Product Dashboard | LUNARA Jewelry & Accessories</title>
  <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/pages.css">
  <script src="js/main.js" defer></script>
</head>
<body>
  <div class="top-message">Little details make every day special <span>✦</span> Welcome to LUNARA</div>
  <header class="site-header"><div class="container header-inner"><a class="brand" href="index.html" aria-label="Lunara home"><img src="images/logo.svg" alt="LUNARA logo"></a><button class="menu-button" id="menuButton" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mainNavigation" type="button"><span></span><span></span><span></span></button><nav class="main-nav" id="mainNavigation" aria-label="Main navigation"><a href="index.html">Home</a><a href="products.php">Products</a><a href="categories.html">Categories</a><a href="about.html">About Us</a><a href="contact.html">Contact</a><a class="nav-register" href="register.html">Sign Up <span>↗</span></a></nav></div></header>
  <main>
    <section class="container section dashboard-page">
      <div class="dashboard-heading"><div><p class="small-label">LUNARA / PROJECT DASHBOARD</p><h1>Product <em>Dashboard.</em></h1><p>Add, edit, delete, and search for products in the MySQL database.</p></div><a href="products.php" class="button button-outline">View Store ↗</a></div>
      <p class="dashboard-disclaimer">This dashboard is for a local class demonstration and does not include administrator login.</p>
      <?php if ($successMessage !== ''): ?><div class="notice notice-success" role="status"><?php echo h($successMessage); ?></div><?php endif; ?>
      <?php if ($errorMessage !== ''): ?><div class="notice notice-error" role="alert"><?php echo h($errorMessage); ?></div><?php endif; ?>
      <div class="dashboard-stat-grid"><div class="dashboard-stat"><span>Products</span><strong><?php echo $productCount; ?></strong><small>Accessories in the store</small></div><div class="dashboard-stat"><span>Customers</span><strong><?php echo $customerCount; ?></strong><small>Demo registrations</small></div><div class="dashboard-stat"><span>Messages</span><strong><?php echo $messageCount; ?></strong><small>Contact form entries</small></div></div>
      <div class="dashboard-grid">
        <section class="dashboard-panel" id="productForm"><div class="panel-heading"><p class="small-label">PRODUCT MANAGEMENT</p><h2><?php echo $editMode ? 'Edit Product' : 'Add New Product'; ?></h2><p>All fields are required.</p></div>
          <form action="dashboard.php<?php echo $editMode ? '?edit=' . (int) $form['id'] : ''; ?>" method="post" class="admin-form">
            <input type="hidden" name="csrf" value="<?php echo h($token); ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?php echo (int) $form['id']; ?>">
            <div class="field"><label for="adminName">Product Name</label><input type="text" name="name" id="adminName" value="<?php echo h($form['name']); ?>" maxlength="120" required></div>
            <div class="field-row"><div class="field"><label for="adminCategory">Category</label><select name="category" id="adminCategory" required><?php foreach (categories() as $option): ?><option value="<?php echo h($option); ?>" <?php echo $form['category'] === $option ? 'selected' : ''; ?>><?php echo h($option); ?></option><?php endforeach; ?></select></div><div class="field"><label for="adminPrice">Price (SAR)</label><input type="number" name="price" id="adminPrice" step="0.01" min="0.01" max="9999.99" value="<?php echo h($form['price']); ?>" required></div></div>
            <div class="field"><label for="adminDescription">Description</label><textarea name="description" id="adminDescription" rows="4" maxlength="2000" required><?php echo h($form['description']); ?></textarea></div>
            <div class="field"><label for="adminImage">Product Image</label><select name="image" id="adminImage" required><?php foreach ($images as $image): ?><option value="<?php echo h($image); ?>" <?php echo $form['image'] === $image ? 'selected' : ''; ?>><?php echo h(ucwords(str_replace('-', ' ', preg_replace('/^\d+-/', '', basename($image, '.svg'))))); ?></option><?php endforeach; ?></select></div>
            <div class="field-row"><div class="field"><label for="adminMaterial">Material</label><input type="text" name="material" id="adminMaterial" maxlength="100" value="<?php echo h($form['material']); ?>" required></div><div class="field"><label for="adminColor">Color</label><input type="text" name="color" id="adminColor" maxlength="60" value="<?php echo h($form['color']); ?>" required></div></div>
            <div class="field"><label for="adminSize">Size</label><input type="text" name="size" id="adminSize" maxlength="50" value="<?php echo h($form['size']); ?>" required></div>
            <div class="admin-actions"><button type="submit" class="button button-dark"><?php echo $editMode ? 'Update Product' : 'Add Product'; ?> ↗</button><?php if ($editMode): ?><a class="button button-outline" href="dashboard.php#productForm">Cancel</a><?php endif; ?></div>
          </form>
        </section>
        <section class="dashboard-panel dashboard-products"><div class="panel-heading"><p class="small-label">DATABASE PRODUCTS</p><h2>Manage Products</h2></div>
          <form action="dashboard.php" method="get" class="dashboard-search"><label for="dashboardSearch">Search by name or category</label><div class="dashboard-search-row"><input type="search" name="search" id="dashboardSearch" maxlength="80" value="<?php echo h($search); ?>" placeholder="e.g. Rings"><button type="submit" class="button button-dark">Search</button></div></form>
          <p class="table-count">Showing <?php echo count($products); ?> product(s)</p>
          <div class="table-scroll"><table class="dashboard-table"><thead><tr><th scope="col">Image</th><th scope="col">Product</th><th scope="col">Price</th><th scope="col">Actions</th></tr></thead><tbody>
            <?php foreach ($products as $product): ?><tr><td><img class="table-thumb" src="<?php echo h($product['image']); ?>" alt=""></td><td><strong><?php echo h($product['name']); ?></strong><small><?php echo h($product['category']); ?></small></td><td>SAR <?php echo number_format((float) $product['price'], 2); ?></td><td><div class="row-actions"><a href="dashboard.php?edit=<?php echo (int) $product['id']; ?>#productForm" class="action-edit">Edit</a><form action="dashboard.php" method="post" onsubmit="return confirm('Delete this product?')"><input type="hidden" name="csrf" value="<?php echo h($token); ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo (int) $product['id']; ?>"><button type="submit" class="action-delete">Delete</button></form></div></td></tr><?php endforeach; ?>
            <?php if (count($products) === 0): ?><tr><td colspan="4">No products to display.</td></tr><?php endif; ?>
          </tbody></table></div>
        </section>
      </div>
      <section class="dashboard-panel recent-panel"><div class="panel-heading"><p class="small-label">CONTACT FORM ACTIVITY</p><h2>Recent Messages</h2><p>New messages from the Contact page appear here.</p></div><div class="table-scroll"><table class="dashboard-table"><thead><tr><th scope="col">Name</th><th scope="col">Subject</th><th scope="col">Date</th></tr></thead><tbody><?php foreach ($recentMessages as $message): ?><tr><td><?php echo h($message['full_name']); ?></td><td><?php echo h($message['subject']); ?></td><td><?php echo h($message['created_at']); ?></td></tr><?php endforeach; ?><?php if (count($recentMessages) === 0): ?><tr><td colspan="3">No messages yet.</td></tr><?php endif; ?></tbody></table></div></section>
    </section>
  </main>
  <footer class="site-footer"><div class="container footer-content"><div class="footer-brand"><a href="index.html" class="footer-logo">LUNARA <span>✦</span></a><p>Jewelry & Accessories</p><p>Little pieces that make your style shine.</p></div><div class="footer-links"><h3>Quick Links</h3><a href="index.html">Home</a><a href="products.php">Products</a><a href="categories.html">Categories</a><a href="about.html">About Us</a></div><div class="footer-links"><h3>Help & Information</h3><a href="contact.html">Contact Us</a><a href="register.html">Register</a><a href="dashboard.php">Product Dashboard</a><a href="https://www.pinterest.com/" target="_blank" rel="noopener noreferrer">Style Inspiration ↗</a></div><div class="footer-message"><h3>Stay Inspired</h3><p>Explore our accessories and find ideas for your next look.</p><a href="contact.html" class="footer-contact">Get in touch ↗</a></div></div><div class="container footer-bottom"><p>© 2026 LUNARA. All rights reserved.</p><p>Made with care and a little sparkle ✦</p></div></footer>
</body>
</html>
