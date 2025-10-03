<?php
include '../include/config.php';

$categoryFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 12;

$sql = "SELECT p.*, c.CategoryName FROM tblposts p JOIN tblcategory c ON p.CategoryId = c.id WHERE p.IsActive = 1";

if ($categoryFilter > 0) {
    $sql .= " AND p.CategoryId = $categoryFilter";
}

switch ($sortBy) {
    case 'oldest': $sql .= " ORDER BY p.CreatedAt ASC"; break;
    case 'title': $sql .= " ORDER BY p.PostTitle ASC"; break;
    default: $sql .= " ORDER BY p.CreatedAt DESC"; break;
}

$countSql = "SELECT COUNT(*) as total FROM tblposts p WHERE p.IsActive = 1";
if ($categoryFilter > 0) {
    $countSql .= " AND p.CategoryId = $categoryFilter";
}

$totalResult = $conn->query($countSql);
$totalNews = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalNews / $perPage);

if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;

$offset = ($page - 1) * $perPage;
$sql .= " LIMIT $perPage OFFSET $offset";

$result = $conn->query($sql);
$news = [];
while($row = $result->fetch_assoc()) {
    $news[] = $row;
}

$categories = $conn->query("SELECT * FROM tblcategory");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جميع الأخبار - أخبار العالم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles/newscss.css">
</head>
<body>
    <div class="container">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-newspaper"></i> جميع الأخبار</h1>
                    <p class="mb-0">عرض <span class="results-count"><?php echo $totalNews; ?></span> خبر في الموقع</p>
                </div>
                <div class="col-md-4 text-start">
                    <a href="news_websites.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-right"></i> العودة للرئيسية
                    </a>
                </div>
            </div>
        </div>

        <div class="filter-section">
            <div class="row">
                <div class="col-md-6">
                    <form method="GET" class="row g-2">
                        <div class="col-md-6">
                            <label for="category" class="form-label">التصنيف:</label>
                            <select name="category" id="category" class="form-select" onchange="this.form.submit()">
                                <option value="0">جميع التصنيفات</option>
                                <?php while($cat = $categories->fetch_assoc()): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $categoryFilter == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo $cat['CategoryName']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php if (!empty($news)): ?>
            <div class="news-grid">
                <?php foreach ($news as $item): ?>
                    <div class="news-card">
                        <img src="<?php echo UPLOAD_DIR . $item['PostImage']; ?>" alt="<?php echo $item['PostTitle']; ?>">
                        <div class="news-card-content">
                            <span class="category-badge"><?php echo $item['CategoryName']; ?></span>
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
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-newspaper"></i>
                <h3>لا توجد أخبار</h3>
                <p>لم يتم العثور على أي أخبار تطابق معايير البحث.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>