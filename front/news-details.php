<?php
include '../include/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<div class='alert alert-danger text-center mt-4'>الخبر غير موجود</div>");
}

$postId = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT p.*, c.CategoryName FROM tblposts p JOIN tblcategory c ON p.CategoryId = c.id WHERE p.id = ? AND p.IsActive = 1");
$stmt->bind_param("i", $postId);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    die("<div class='alert alert-danger text-center mt-4'>الخبر غير موجود</div>");
}

$relatedStmt = $conn->prepare("SELECT id, PostTitle, PostImage, CreatedAt FROM tblposts WHERE CategoryId = ? AND id != ? AND IsActive = 1 ORDER BY CreatedAt DESC LIMIT 4");
$relatedStmt->bind_param("ii", $post['CategoryId'], $postId);
$relatedStmt->execute();
$relatedResult = $relatedStmt->get_result();
$relatedPosts = [];
while($row = $relatedResult->fetch_assoc()) {
    $relatedPosts[] = $row;
}

$latestPosts = $conn->query("SELECT id, PostTitle, PostImage, CreatedAt FROM tblposts WHERE IsActive = 1 ORDER BY CreatedAt DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post['PostTitle']; ?> - أخبار العالم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles/newscss.css">
</head>
<body>
    <div class="news-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <span class="category-badge"><?php echo $post['CategoryName']; ?></span>
                    <h1 class="display-5 fw-bold mb-3"><?php echo $post['PostTitle']; ?></h1>
                    <div class="news-meta">
                        <div class="d-flex justify-content-center align-items-center flex-wrap">
                            <div class="mx-3">
                                <i class="far fa-clock"></i>
                                <?php echo date('Y-m-d', strtotime($post['CreatedAt'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="news-content">
                    <div class="text-center mb-4">
                        <img src="<?php echo UPLOAD_DIR . $post['PostImage']; ?>" alt="<?php echo $post['PostTitle']; ?>" class="news-image img-fluid">
                    </div>
                    <div class="news-body">
                        <?php echo nl2br($post['PostDetails']); ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card related-news-card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-fire"></i> أحدث الأخبار</h5>
                    </div>
                    <div class="card-body">
                        <?php while($latest = $latestPosts->fetch_assoc()): ?>
                            <div class="d-flex mb-3">
                                <img src="<?php echo UPLOAD_DIR . $latest['PostImage']; ?>" alt="<?php echo $latest['PostTitle']; ?>" style="width: 70px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <div class="ms-3">
                                    <h6 style="font-size: 14px; margin-bottom: 5px;">
                                        <a href="news-details.php?id=<?php echo $latest['id']; ?>" class="text-dark text-decoration-none">
                                            <?php echo substr($latest['PostTitle'], 0, 40); ?>...
                                        </a>
                                    </h6>
                                    <small class="text-muted"><?php echo date('Y-m-d', strtotime($latest['CreatedAt'])); ?></small>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>