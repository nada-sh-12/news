<?php
include '../include/config.php';

checkLogin();

$categories_result = $conn->query("SELECT * FROM tblcategory ORDER BY id DESC");
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

$subcategories_result = $conn->query("
    SELECT sc.*, c.CategoryName 
    FROM tblsubcategory sc 
    JOIN tblcategory c ON sc.CategoryId = c.id 
    ORDER BY sc.SubCategoryId DESC
");
$subcategories = [];
while ($row = $subcategories_result->fetch_assoc()) {
    $subcategories[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_subcategory'])) {
    $categoryId = $_POST['category_id'];
    $subcategoryName = $_POST['subcategory_name'];
    $description = $_POST['description'];
    
    $stmt = $conn->prepare("INSERT INTO tblsubcategory (CategoryId, SubcategoryName, SubCatDescription) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $categoryId, $subcategoryName, $description);
    
    if ($stmt->execute()) {
        $success = "تم إضافة التصنيف الفرعي بنجاح";
        header("Location: sub-category.php?success=" . urlencode($success));
        exit();
    } else {
        $error = "حدث خطأ أثناء إضافة التصنيف الفرعي";
    }
}

if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    
    $stmt = $conn->prepare("SELECT COUNT(*) FROM tblposts WHERE SubCategoryId = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $stmt->bind_result($postCount);
    $stmt->fetch();
    $stmt->close();
    
    if ($postCount == 0) {
        $stmt = $conn->prepare("DELETE FROM tblsubcategory WHERE SubCategoryId = ?");
        $stmt->bind_param("i", $deleteId);
        if ($stmt->execute()) {
            $success = "تم حذف التصنيف الفرعي بنجاح";
            header("Location: sub-category.php?success=" . urlencode($success));
            exit();
        } else {
            $error = "حدث خطأ أثناء حذف التصنيف الفرعي";
        }
    } else {
        $error = "لا يمكن حذف التصنيف الفرعي لأنه مرتبط بأخبار";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة التصنيفات الفرعية - نظام إدارة الأخبار</title>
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
                <h2>إدارة التصنيفات الفرعية</h2>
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

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">إضافة تصنيف فرعي جديد</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="add_subcategory" value="1">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">التصنيف الرئيسي</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">اختر التصنيف الرئيسي</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"><?php echo $category['CategoryName']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subcategory_name" class="form-label">اسم التصنيف الفرعي</label>
                                <input type="text" class="form-control" id="subcategory_name" name="subcategory_name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">الوصف</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">إضافة تصنيف فرعي</button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">قائمة التصنيفات الفرعية</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>اسم التصنيف الفرعي</th>
                                        <th>التصنيف الرئيسي</th>
                                        <th>الوصف</th>
                                        <th>عدد الأخبار</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($subcategories) > 0): ?>
                                        <?php foreach ($subcategories as $subcategory): ?>
                                            <tr>
                                                <td><?php echo $subcategory['SubCategoryId']; ?></td>
                                                <td><?php echo $subcategory['SubcategoryName']; ?></td>
                                                <td><?php echo $subcategory['CategoryName']; ?></td>
                                                <td><?php echo strlen($subcategory['SubCatDescription']) > 50 ? substr($subcategory['SubCatDescription'], 0, 50) . '...' : $subcategory['SubCatDescription']; ?></td>
                                                <td>
                                                    <?php 
                                                    $stmt = $conn->prepare("SELECT COUNT(*) FROM tblposts WHERE SubCategoryId = ?");
                                                    $stmt->bind_param("i", $subcategory['SubCategoryId']);
                                                    $stmt->execute();
                                                    $stmt->bind_result($count);
                                                    $stmt->fetch();
                                                    $stmt->close();
                                                    echo $count;
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="sub-category.php?delete_id=<?php echo $subcategory['SubCategoryId']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا التصنيف الفرعي؟')">حذف</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">لا يوجد تصنيفات فرعية</td>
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