<?php
$pageTitle = "Posts";
include('includes/navbar.php');
include('post-bg.php');
include('config/db_connect.php');

if (isset($_GET['slug'])) {
    if ($_GET['slug'] == null) {
        redirect('posts.php', '');
    }
} else {
    redirect('posts.php', '');
}

$slug = validate($_GET['slug']);

// Fetch from Supabase
try {
    $query = "SELECT * FROM services WHERE status = :status AND slug = :slug LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':status', 0, PDO::PARAM_INT);
    $stmt->bindValue(':slug', $slug, PDO::PARAM_STR);
    $stmt->execute();
    $rowData = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$rowData) {
        redirect('posts.php', '');
    }
} catch (PDOException $e) {
    die('Query Failed: ' . $e->getMessage());
}

// Prepare values for MySQL insert
$name = $rowData['name'];
$author = $rowData['author'];
$created_at = $rowData['created_at'];
$image = $rowData['image'];
$long_description = $rowData['long_description'];
$status = $rowData['status'];

// Save to local MySQL if not already there
$checkQuery = "SELECT id FROM services WHERE slug = ?";
$checkStmt = mysqli_prepare($conn, $checkQuery);
mysqli_stmt_bind_param($checkStmt, "s", $slug);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_store_result($checkStmt);

if (mysqli_stmt_num_rows($checkStmt) === 0) {
    $query_mysql = "INSERT INTO services (name, slug, author, created_at, image, long_description, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt_mysql = mysqli_prepare($conn, $query_mysql);
    if ($stmt_mysql) {
        mysqli_stmt_bind_param($stmt_mysql, "ssssssi", $name, $slug, $author, $created_at, $image, $long_description, $status);
        mysqli_stmt_execute($stmt_mysql);
        mysqli_stmt_close($stmt_mysql);
    } else {
        echo "Failed to save to local DB: " . mysqli_error($conn);
    }
    echo "Post copied to localhost.<br>";
} else {
   // echo "Post already exists in localhost.<br>";
}
?>

<div class="py-4 mt-3 bg-light">
    <div class="container">
        <h2 class="text-dark text-center"><?= htmlspecialchars($rowData['name']); ?></h2>
        <p class="text-dark text-center">
            <span>Author: <?= htmlspecialchars($rowData['author']); ?></span> | 
            <span>Date: <?= htmlspecialchars($rowData['created_at']); ?></span>
        </p>
    </div>
</div>

<div class="py-4 mb-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-body shadow-lg">
                    <div class="underline"></div>
                    <div class="mb-3">
                        <?php if (!empty($rowData['image'])) : ?>
                            <img src="<?= htmlspecialchars($rowData['image']); ?>" class="w-100 rounded" alt="Img" style="min-height:200px; max-height:500px;" />
                        <?php else : ?>
                            <img src="assets/img/no-image.png" class="w-100 rounded" alt="Img" style="min-height:200px; max-height:500px;" />
                        <?php endif; ?>
                    </div>

                    <p class="text-dark">
                        <?= htmlspecialchars($rowData['long_description']); ?>
                    </p>

                    <div class="d-flex justify-content-end">
                        <a href="index.php" class="btn btn-danger" style="width: 80px;">Back</a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
