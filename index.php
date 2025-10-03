<?php
session_start();

$categories = ["Electronics", "Books", "Home", "Clothing", "Toys"];

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        ["id" => 1, "name" => "USB-C Charger", "description" => "Fast 20W charger compatible with most phones.", "price" => 12.99, "category" => "Electronics"],
        ["id" => 2, "name" => "Notebook A5", "description" => "160 ruled pages with soft cover.", "price" => 4.50, "category" => "Books"]
    ];
}

$products = $_SESSION['products'];
$errors = [];
$submittedData = ["name"=>"", "description"=>"", "price"=>"", "category"=>""];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedData['name'] = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $submittedData['description'] = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS));
    $priceRaw = trim($_POST['price'] ?? "");
    $submittedData['price'] = $priceRaw;
    $submittedData['category'] = trim(filter_input(INPUT_POST, 'category', FILTER_SANITIZE_SPECIAL_CHARS));

    if ($submittedData['name'] === "") {
        $errors['name'] = "Name is required.";
    } elseif (mb_strlen($submittedData['name']) > 60) {
        $errors['name'] = "Name must be at most 60 characters.";
    }

    if ($submittedData['description'] === "") {
        $errors['description'] = "Description is required.";
    } elseif (mb_strlen($submittedData['description']) < 5) {
        $errors['description'] = "Description must be at least 5 characters.";
    }

    if ($priceRaw === "") {
        $errors['price'] = "Price is required.";
    } elseif (!is_numeric($priceRaw)) {
        $errors['price'] = "Price must be a number.";
    } elseif (floatval($priceRaw) <= 0) {
        $errors['price'] = "Price must be greater than 0.";
    }

    if ($submittedData['category'] === "" || !in_array($submittedData['category'], $categories, true)) {
        $errors['category'] = "Please choose a valid category.";
    }

    if (empty($errors)) {
        $newId = 1;
        if (!empty($products)) {
            $ids = array_column($products, 'id');
            $newId = max($ids) + 1;
        }
        $products[] = [
            "id" => $newId,
            "name" => $submittedData['name'],
            "description" => $submittedData['description'],
            "price" => floatval($priceRaw),
            "category" => $submittedData['category']
        ];
        $_SESSION['products'] = $products;
        $_SESSION['flash_success'] = "Product added successfully.";
        $submittedData = ["name"=>"", "description"=>"", "price"=>"", "category"=>""];
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    } else {
        $_SESSION['flash_error'] = "Please fix the errors below and resubmit.";
    }
}

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PHP Product Inventory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">
            <h1 class="mb-4">Product Inventory</h1>

            <?php if ($flashSuccess): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($flashSuccess); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors) || $flashError): ?>
                <div class="alert alert-danger mb-4">
                    <?php echo htmlspecialchars($flashError ?? "There were errors with your submission."); ?>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header">Add Product</div>
                <div class="card-body">
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                                id="name" name="name"
                                value="<?php echo htmlspecialchars($submittedData['name']); ?>"
                                maxlength="60">
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?php echo htmlspecialchars($errors['name']); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"
                                id="description" name="description" rows="3"><?php echo htmlspecialchars($submittedData['description']); ?></textarea>
                            <?php if (isset($errors['description'])): ?>
                                <div class="invalid-feedback"><?php echo htmlspecialchars($errors['description']); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input
                                type="text"
                                class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>"
                                id="price" name="price"
                                value="<?php echo htmlspecialchars($submittedData['price']); ?>">
                            <?php if (isset($errors['price'])): ?>
                                <div class="invalid-feedback"><?php echo htmlspecialchars($errors['price']); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select
                                class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>"
                                id="category" name="category">
                                <option value="">Choose...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>"
                                        <?php echo ($submittedData['category'] === $cat) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['category'])): ?>
                                <div class="invalid-feedback"><?php echo htmlspecialchars($errors['category']); ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary">Add</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Products</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th style="width: 120px;">Price</th>
                                    <th style="width: 150px;">Category</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($products)): ?>
                                <tr><td colspan="5" class="text-center py-4">No products yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars((string)$p['id']); ?></td>
                                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                                        <td><?php echo htmlspecialchars($p['description']); ?></td>
                                        <td><?php echo htmlspecialchars(number_format((float)$p['price'], 2)); ?></td>
                                        <td><?php echo htmlspecialchars($p['category']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <p class="text-muted mt-3 mb-0">For Part 4, create a public repository named <code>php-product-inventory</code> and push this <code>index.php</code>. Include the repository URL in your submission.</p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
