<?php
include '../include/config.php';

checkLogin();

$result = $conn->query("
    SELECT p.*, c.CategoryName, s.SubcategoryName 
    FROM tblposts p 
    JOIN tblcategory c ON p.CategoryId = c.id 
    JOIN tblsubcategory s ON p.SubCategoryId = s.SubCategoryId 
    WHERE p.IsActive = 0 
    ORDER BY p.CreatedAt DESC
");
$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

if (isset($_GET['restore_id'])) {
    $restoreId = $_GET['restore_id'];
    $stmt = $conn->prepare("UPDATE tblposts SET IsActive = 1 WHERE id = ?");
    $stmt->bind_param("i", $restoreId);
    if ($stmt->execute()) {
        $success = "تم استعادة الخبر بنجاح";
        header("Location: trash-posts.php?success=" . urlencode($success));
        exit();
    } else {
        $error = "حدث خطأ أثناء استعادة الخبر";
    }
}

if (isset($_GET['permanent_delete_id'])) {
    $deleteId = $_GET['permanent_delete_id'];
    
    $stmt = $conn->prepare("SELECT PostImage FROM tblposts WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();
    
    if ($post && $post['PostImage'] && file_exists(UPLOAD_DIR . $post['PostImage'])) {
        unlink(UPLOAD_DIR . $post['PostImage']);
    }
    
    $stmt = $conn->prepare("DELETE FROM tblposts WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    if ($stmt->execute()) {
        $success = "تم حذف الخبر نهائياً بنجاح";
        header("Location: trash-posts.php?success=" . urlencode($success));
        exit();
    } else {
        $error = "حدث خطأ أثناء حذف الخبر";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأخبار المحذوفة - نظام إدارة الأخبار</title>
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
                <h2>الأخبار المحذوفة</h2>
                <div class="user-info">
                    <span>مرحباً, <?php echo $_SESSION['username']; ?></span>
                </div>
            </div>

            <div class="content">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success"><?php echo $_GET['success']; ?></div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>عنوان الخبر</th>
                                        <th>التصنيف</th>
                                        <th>الصورة</th>
                                        <th>التاريخ</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($posts) > 0): ?>
                                        <?php foreach ($posts as $post): ?>
                                            <tr>
                                                <td><?php echo $post['id']; ?></td>
                                                <td><?php echo $post['PostTitle']; ?></td>
                                                <td><?php echo $post['CategoryName'] . ' - ' . $post['SubcategoryName']; ?></td>
                                                <td>
                                                    <?php if ($post['PostImage']): ?>
                                                        <img src="<?php echo UPLOAD_DIR . $post['PostImage']; ?>" alt="صورة الخبر" width="50" height="50">
                                                    <?php else: ?>
                                                        <span>لا توجد صورة</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo $post['CreatedAt']; ?></td>
                                                <td>
                                                    <a href="trash-posts.php?restore_id=<?php echo $post['id']; ?>" class="btn btn-sm btn-success">استعادة</a>
                                                    <a href="trash-posts.php?permanent_delete_id=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف النهائي لهذا الخبر؟')">حذف نهائي</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">لا توجد أخبار محذوفة</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>