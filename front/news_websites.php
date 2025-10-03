<?php
include '../include/config.php';

$breakingNews = $conn->query("SELECT * FROM tblposts WHERE IsActive = 1 ORDER BY CreatedAt DESC LIMIT 3");
$mainStory = $conn->query("
    SELECT p.*, c.CategoryName 
    FROM tblposts p 
    JOIN tblcategory c ON p.CategoryId = c.id 
    WHERE p.IsActive = 1 
    ORDER BY p.CreatedAt DESC 
    LIMIT 1
")->fetch_assoc();
$latestNews = $conn->query("
    SELECT p.*, c.CategoryName 
    FROM tblposts p 
    JOIN tblcategory c ON p.CategoryId = c.id 
    WHERE p.IsActive = 1 
    ORDER BY p.CreatedAt DESC 
    LIMIT 6
");
$popularNews = $conn->query("
    SELECT p.*, c.CategoryName 
    FROM tblposts p 
    JOIN tblcategory c ON p.CategoryId = c.id 
    WHERE p.IsActive = 1 
    ORDER BY p.id DESC 
    LIMIT 5
");
$worldNews = $conn->query("
    SELECT p.*, c.CategoryName 
    FROM tblposts p 
    JOIN tblcategory c ON p.CategoryId = c.id 
    WHERE p.CategoryId = 3 AND p.IsActive = 1 
    ORDER BY p.CreatedAt DESC 
    LIMIT 3
");
$categories = $conn->query("SELECT * FROM tblcategory");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أخبار العالم - الموقع الإخباري الأول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles/newscss.css">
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
                        <input type="text" name="q" class="form-control" placeholder="ابحث عن أخبار...">
                        <button type="submit" style="display: none;">بحث</button>
                    </form>
                </div>
                <div class="col-lg-3 col-md-4 col-6 text-start">
                    <div class="col-lg-3 col-md-4 col-6 text-start">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <div class="d-flex justify-content-between align-items-center w-100">
                                    <span class="text-muted">مرحباً, <?php echo $_SESSION['username']; ?></span>

                                    <div>
                                        <?php if ($_SESSION['role'] == 'admin'): ?>
                                            <a href="../dashboard/dashboard.php" class="btn btn-outline-primary btn-sm me-2 ml-2px">
                                                <i class="fas fa-cog"></i> لوحة التحكم
                                            </a>
                                        <?php endif; ?>

                                        <a href="../dashboard/logout.php" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-sign-out-alt"></i> خروج
                                        </a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <a href="../index.php" class="btn btn-primary btn-sm">
                                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                                </a>
                            <?php endif; ?>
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
                                <a class="nav-link active" href="news_websites.php"><i class="fas fa-home"></i> الرئيسية</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="all-news.php">أخبار العالم</a></li>
                            <?php while ($category = $categories->fetch_assoc()): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="category.php?id=<?php echo $category['id']; ?>">
                                        <?php echo $category['CategoryName']; ?>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>

                        <div class="d-md-none mt-3">
                            <div class="search-form">
                                <i class="fas fa-search"></i>
                                <input type="text" class="form-control" placeholder="ابحث عن أخبار...">
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
    </header>

    <div class="breaking-news">
        <div class="container">
            <div class="breaking-news-ticker">
                <div class="breaking-label">عاجل</div>
                <div class="news-ticker">
                    <span>
                        <?php if ($breakingNews->num_rows > 0): ?>
                            <?php while ($news = $breakingNews->fetch_assoc()): ?>
                                <a href="news-details.php?id=<?php echo $news['id']; ?>" style="color: white; text-decoration: none;">
                                    <?php echo $news['PostTitle']; ?>
                                </a> |
                            <?php endwhile; ?>
                        <?php else: ?>
                            <a href="#" style="color: white; text-decoration: none;">لا توجد أخبار عاجلة حالياً</a>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <main class="container my-5">
        <div class="row">
            <div class="col-lg-8">
                <?php if ($mainStory): ?>
                    <div class="main-story">
                        <a href="news-details.php?id=<?php echo $mainStory['id']; ?>">
                            <img src="<?php echo UPLOAD_DIR . $mainStory['PostImage']; ?>" alt="<?php echo $mainStory['PostTitle']; ?>">
                        </a>
                        <div class="main-story-content">
                            <span class="category-badge world"><?php echo $mainStory['CategoryName']; ?></span>
                            <h2 class="main-story-title">
                                <a href="news-details.php?id=<?php echo $mainStory['id']; ?>" style="color: white; text-decoration: none;">
                                    <?php echo $mainStory['PostTitle']; ?>
                                </a>
                            </h2>
                            <div class="news-card-meta">
                                <i class="far fa-clock"></i>
                                <?php echo date('Y-m-d', strtotime($mainStory['CreatedAt'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="daily-section">
                    <div class="section-header">
                        <h3 class="section-title">أحدث الأخبار</h3>
                        <a href="all-news.php" class="view-all">عرض الكل <i class="fas fa-arrow-left"></i></a>
                    </div>

                    <div class="news-grid">
                        <?php if ($latestNews->num_rows > 0): ?>
                            <?php while ($news = $latestNews->fetch_assoc()): ?>
                                <div class="news-card">
                                    <a href="news-details.php?id=<?php echo $news['id']; ?>">
                                        <img src="<?php echo UPLOAD_DIR . $news['PostImage']; ?>" alt="<?php echo $news['PostTitle']; ?>">
                                    </a>
                                    <div class="news-card-content">
                                        <span class="category-badge"><?php echo $news['CategoryName']; ?></span>
                                        <h4 class="news-card-title">
                                            <a href="news-details.php?id=<?php echo $news['id']; ?>" style="color: inherit; text-decoration: none;">
                                                <?php echo $news['PostTitle']; ?>
                                            </a>
                                        </h4>
                                        <div class="news-card-meta">
                                            <i class="far fa-clock"></i>
                                            <?php echo date('Y-m-d', strtotime($news['CreatedAt'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12 text-center">
                                <p>لا توجد أخبار حالياً</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="daily-section">
                    <div class="section-header">
                        <h3 class="section-title">أخبار العالم</h3>
                        <a href="category.php?id=3" class="view-all">عرض الكل <i class="fas fa-arrow-left"></i></a>
                    </div>

                    <div class="news-grid">
                        <?php if ($worldNews->num_rows > 0): ?>
                            <?php while ($news = $worldNews->fetch_assoc()): ?>
                                <div class="news-card">
                                    <a href="news-details.php?id=<?php echo $news['id']; ?>">
                                        <img src="<?php echo UPLOAD_DIR . $news['PostImage']; ?>" alt="<?php echo $news['PostTitle']; ?>">
                                    </a>
                                    <div class="news-card-content">
                                        <h4 class="news-card-title">
                                            <a href="news-details.php?id=<?php echo $news['id']; ?>" style="color: inherit; text-decoration: none;">
                                                <?php echo $news['PostTitle']; ?>
                                            </a>
                                        </h4>
                                        <div class="news-card-meta">
                                            <i class="far fa-clock"></i>
                                            <?php echo date('Y-m-d', strtotime($news['CreatedAt'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12 text-center">
                                <p>لا توجد أخبار عالمية حالياً</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-widget">
                    <h4 class="widget-title">الأكثر قراءة</h4>
                    <?php if ($popularNews->num_rows > 0): ?>
                        <?php while ($news = $popularNews->fetch_assoc()): ?>
                            <div class="popular-news-item">
                                <a href="news-details.php?id=<?php echo $news['id']; ?>">
                                    <img src="<?php echo UPLOAD_DIR . $news['PostImage']; ?>" alt="<?php echo $news['PostTitle']; ?>" class="popular-news-img">
                                </a>
                                <div>
                                    <h5 class="popular-news-title">
                                        <a href="news-details.php?id=<?php echo $news['id']; ?>" style="color: inherit; text-decoration: none;">
                                            <?php echo $news['PostTitle']; ?>
                                        </a>
                                    </h5>
                                    <div class="news-card-meta">
                                        <?php echo date('Y-m-d', strtotime($news['CreatedAt'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center">لا توجد أخبار</p>
                    <?php endif; ?>
                </div>

                <div class="sidebar-widget">
                    <h4 class="widget-title">أخبار عاجلة</h4>
                    <div class="urgent-news">
                        <?php
                        $urgentNews = $conn->query("SELECT * FROM tblposts WHERE IsActive = 1 ORDER BY CreatedAt DESC LIMIT 3");
                        if ($urgentNews->num_rows > 0):
                            while ($news = $urgentNews->fetch_assoc()):
                        ?>
                                <div class="news-card mb-3">
                                    <div class="news-card-content">
                                        <h5 class="news-card-title">
                                            <a href="news-details.php?id=<?php echo $news['id']; ?>" style="color: inherit; text-decoration: none;">
                                                <?php echo $news['PostTitle']; ?>
                                            </a>
                                        </h5>
                                        <div class="news-card-meta">
                                            <i class="far fa-clock"></i>
                                            <?php echo date('H:i', strtotime($news['CreatedAt'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <p class="text-center">لا توجد أخبار عاجلة</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sidebar-widget text-center">
                    <h4 class="widget-title">إعلان</h4>
                    <div class="ad-placeholder" style="background-color: #f0f0f0; padding: 60px 20px; border-radius: 8px;">
                        <a href="https://example.com" target="_blank">
                            <img src="upload/33.jpg" alt="إعلان" style="width:100%;">
                        </a>
                    </div>
                </div>
            </div>
        </div>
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
    <script src="scripts/newsjs.js"></script>
</body>

</html>