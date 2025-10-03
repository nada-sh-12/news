<?php
include '../include/config.php';

checkLogin();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - نظام إدارة الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
           <div class="sidebar">
      <div class="sidebar-header">
        <h3>BREAKING NEWS</h3>
      </div>
      <ul class="sidebar-nav">
        <li class="nav-title">NAVIGATION</li>
        <li class="nav-item active"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li class="nav-item"><a href="sub-admins.php"><i class="fas fa-users"></i> Sub-admins</a></li>
        <li class="nav-item"><a href="category.php"><i class="fas fa-tags"></i> Category</a></li>
        <li class="nav-item"><a href="sub-category.php"><i class="fas fa-tag"></i> Sub Category</a></li>
        <li class="nav-title">Posts (News)</li>
        <li class="nav-item"><a href="add-post.php"><i class="fas fa-plus-circle"></i> Add Posts</a></li>
        <li class="nav-item"><a href="manage-posts.php"><i class="fas fa-tasks"></i> Manage Posts</a></li>
        <li class="nav-item"><a href="trash-posts.php"><i class="fas fa-trash"></i> Trash Posts</a></li>
        <li class="nav-item"><a href="../front/news_websites.php"><i class="fas fa-globe"></i> Web Site</a></li>
        <li class="nav-item mt-5"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </div>

        <div class="main-content">
            <div class="header">
                <h2>لوحة التحكم</h2>
                <div class="user-info">
                    <span>مرحباً, <?php echo $_SESSION['username']; ?></span>
                </div>
            </div>

            <div class="content">
                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <div class="stat-info">
                                <h4>إجمالي الأخبار</h4>
                                <h2>
                                    <?php
                                    $result = $conn->query("SELECT COUNT(*) FROM tblposts");
                                    echo $result->fetch_row()[0];
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-info">
                                <h4>أخبار فعالة</h4>
                                <h2>
                                    <?php
                                    $result = $conn->query("SELECT COUNT(*) FROM tblposts WHERE IsActive = 1");
                                    echo $result->fetch_row()[0];
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-trash"></i>
                            </div>
                            <div class="stat-info">
                                <h4>أخبار محذوفة</h4>
                                <h2>
                                    <?php
                                    $result = $conn->query("SELECT COUNT(*) FROM tblposts WHERE IsActive = 0");
                                    echo $result->fetch_row()[0];
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="recent-posts mt-5">
                    <h4>أحدث الأخبار</h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>عنوان الخبر</th>
                                            <th>التصنيف</th>
                                            <th>الحالة</th>
                                            <th>التاريخ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = $conn->query("
                                            SELECT p.*, c.CategoryName, s.SubcategoryName 
                                            FROM tblposts p 
                                            JOIN tblcategory c ON p.CategoryId = c.id 
                                            JOIN tblsubcategory s ON p.SubCategoryId = s.SubCategoryId 
                                            ORDER BY p.CreatedAt DESC LIMIT 5
                                        ");

                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $status = $row['IsActive'] == 1 ?
                                                    '<span class="badge bg-success">فعال</span>' :
                                                    '<span class="badge bg-danger">غير فعال</span>';

                                                echo "
                                                    <tr>
                                                        <td>{$row['id']}</td>
                                                        <td>{$row['PostTitle']}</td>
                                                        <td>{$row['CategoryName']} - {$row['SubcategoryName']}</td>
                                                        <td>$status</td>
                                                        <td>{$row['CreatedAt']}</td>
                                                    </tr>
                                                ";
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>