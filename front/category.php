<?php
include '../include/config.php';

$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = $conn->query("SELECT * FROM tblcategory WHERE id = $categoryId")->fetch_assoc();

if (!$category) {
    header("Location: index.php");
    exit();
}

$news = $conn->query("SELECT p.*, c.CategoryName FROM tblposts p JOIN tblcategory c ON p.CategoryId = c.id WHERE p.CategoryId = $categoryId AND p.IsActive = 1 ORDER BY p.CreatedAt DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category['CategoryName']; ?> - أخبار العالم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles/newscss.css">
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-folder"></i> <?php echo $category['CategoryName']; ?></h1>
            <p class="mb-0">أخبار <?php echo $category['CategoryName']; ?></p>
        </div>

        <div class="news-grid">
            <?php if($news->num_rows > 0): ?>
                <?php while($item = $news->fetch_assoc()): ?>
                    <div class="news-card">
                        <img src="<?php echo UPLOAD_DIR . $item['PostImage']; ?>" alt="<?php echo $item['PostTitle']; ?>">
                        <div class="news-card-content">
                            <h3 class="news-card-title"><?php echo $item['PostTitle']; ?></h3>
                            <p class="news-card-excerpt">
                                <?php echo substr(strip_tags($item['PostDetails']), 0, 120) . '...'; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="far fa-clock"></i> 
                                    <?php echo date('Y-m-d', strtotime($item['CreatedAt'])); ?>
                                </small>
                                <a href="news-details.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-primary btn-sm">قراءة المزيد</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>لا توجد أخبار في هذا التصنيف</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>