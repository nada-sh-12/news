<?php
require_once '../include/config.php';

$searchQuery = '';
$searchResults = [];
$hasSearched = false;

if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $searchQuery = trim($_GET['q']);
    $hasSearched = true;
    
    $stmt = $conn->prepare("
        SELECT p.*, c.CategoryName 
        FROM tblposts p 
        JOIN tblcategory c ON p.CategoryId = c.id 
        WHERE p.IsActive = 1 
        AND (p.PostTitle LIKE ? OR p.PostDetails LIKE ?)
        ORDER BY p.CreatedAt DESC
    ");
    
    $searchParam = "%$searchQuery%";
    $stmt->bind_param("ss", $searchParam, $searchParam);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $searchResults[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتائج البحث - أخبار العالم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles/search.css">
    
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center py-3">
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="logo">
                        <i class="fas fa-newspaper"></i>
                        <span>أخبار</span> العالم
                    </div>
                </div>
                <div class="col-lg-6 col-md-4 d-none d-md-block">
                    <form class="search-form" method="GET" action="search.php">
                        <i class="fas fa-search"></i>
                        <input type="text" name="q" class="form-control" placeholder="ابحث عن أخبار..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                        <button type="submit" style="display: none;">بحث</button>
                    </form>
                </div>
                <div class="col-lg-3 col-md-4 col-6 text-start">
                    <div class="d-flex align-items-center justify-content-end">
                        <a href="../admin/dashboard.php" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-cog"></i> لوحة التحكم
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg navbar-light bg-white border-top">
            <div class="container">
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php"><i class="fas fa-home"></i> الرئيسية</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="all-news.php">أخبار العالم</a>
                        </li>
                        <?php 
                        $categories = $conn->query("SELECT * FROM tblcategory");
                        while($category = $categories->fetch_assoc()): 
                        ?>
                            <li class="nav-item">
                                <a class="nav-link" href="category.php?id=<?php echo $category['id']; ?>">
                                    <?php echo $category['CategoryName']; ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>

                    <div class="d-md-none mt-3">
                        <form class="search-form" method="GET" action="search.php">
                            <i class="fas fa-search"></i>
                            <input type="text" name="q" class="form-control" placeholder="ابحث عن أخبار..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="search-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-search"></i> نتائج البحث</h1>
                    <?php if ($hasSearched): ?>
                        <p class="mb-0">
                            <?php if (!empty($searchQuery)): ?>
                                <span class="search-results-count"><?php echo count($searchResults); ?></span> نتيجة بحث عن: "<?php echo htmlspecialchars($searchQuery); ?>"
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                    <form class="search-form" method="GET" action="search.php">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="ابحث مرة أخرى..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php if ($hasSearched): ?>
            <?php if (!empty($searchResults)): ?>
                <div class="row">
                    <?php foreach ($searchResults as $result): ?>
                        <div class="col-lg-6 mb-4">
                            <div class="news-card">
                                <a href="news-details.php?id=<?php echo $result['id']; ?>">
                                    <img src="<?php echo UPLOAD_DIR . $result['PostImage']; ?>" alt="<?php echo htmlspecialchars($result['PostTitle']); ?>" 
                                         onerror="this.src='<?php echo UPLOAD_DIR; ?>default.jpg'">
                                </a>
                                <div class="news-card-content">
                                    <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($result['CategoryName']); ?></span>
                                    <h3 class="news-card-title">
                                        <?php echo highlightKeywords($result['PostTitle'], $searchQuery); ?>
                                    </h3>
                                    <p class="news-card-excerpt">
                                        <?php 
                                        $excerpt = strip_tags($result['PostDetails']);
                                        $excerpt = substr($excerpt, 0, 150);
                                        echo highlightKeywords($excerpt, $searchQuery) . '...'; 
                                        ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="far fa-clock"></i> 
                                            <?php echo date('Y-m-d', strtotime($result['CreatedAt'])); ?>
                                        </small>
                                        <a href="news-details.php?id=<?php echo $result['id']; ?>" class="btn btn-outline-primary btn-sm">قراءة المزيد</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>لم نعثر على أي نتائج</h3>
                    <p>لم نتمكن من العثور على أي أخبار تطابق بحثك "<?php echo htmlspecialchars($searchQuery); ?>".</p>
                    <p>حاول استخدام كلمات بحثية أخرى أو تصفح الأقسام المختلفة.</p>
                    <div class="mt-4">
                        <a href="index.php" class="btn btn-primary">العودة إلى الصفحة الرئيسية</a>
                        <a href="all-news.php" class="btn btn-outline-primary">عرض جميع الأخبار</a>
                    </div>
                    <div class="mt-4">
                        <h5>نصائح للبحث:</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-lightbulb"></i> استخدم كلمات رئيسية محددة</li>
                            <li><i class="fas fa-lightbulb"></i> جرب مرادفات للكلمات التي تبحث عنها</li>
                            <li><i class="fas fa-lightbulb"></i> يمكنك البحث بأي جزء من العنوان أو المحتوى</li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h3>ابحث عن الأخبار</h3>
                <p>استخدم مربع البحث أعلاه للبحث عن الأخبار التي تهمك.</p>
                <div class="mt-4">
                    <h5>الأقسام الشائعة:</h5>
                    <div class="row mt-3">
                        <?php 
                        $popularCategories = $conn->query("SELECT * FROM tblcategory LIMIT 6");
                        while($category = $popularCategories->fetch_assoc()): 
                        ?>
                            <div class="col-md-4 mb-2">
                                <a href="category.php?id=<?php echo $category['id']; ?>" class="btn btn-outline-secondary w-100">
                                    <?php echo $category['CategoryName']; ?>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer class="main-footer">
        <div class="container">
            <div class="row">
                

                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">النشرة البريدية</h5>
                    <p>اشترك في نشرتنا البريدية لتصلك آخر الأخبار مباشرة إلى بريدك الإلكتروني</p>
                    <div class="subscribe-form">
                        <form>
                            <div class="input-group mb-3">
                                <input type="email" class="form-control" placeholder="بريدك الإلكتروني" required>
                                <button class="btn btn-primary" type="submit">اشترك</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="copyright">
                <p>© 2025 أخبار العالم. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
function highlightKeywords($text, $searchQuery) {
    if (empty($searchQuery)) return htmlspecialchars($text);
    
    $keywords = explode(' ', $searchQuery);
    $highlightedText = htmlspecialchars($text);
    
    foreach ($keywords as $keyword) {
        if (strlen(trim($keyword)) > 2) {
            $pattern = '/(' . preg_quote(htmlspecialchars($keyword), '/') . ')/i';
            $replacement = '<span class="highlight">$1</span>';
            $highlightedText = preg_replace($pattern, $replacement, $highlightedText);
        }
    }
    
    return $highlightedText;
}
?>