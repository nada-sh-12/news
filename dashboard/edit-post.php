<?php
include '../include/config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$post = null;
if (isset($_GET['id'])) {
    $postId = $_GET['id'];
    $stmt = $conn->prepare("
        SELECT p.*, c.CategoryName, s.SubcategoryName 
        FROM tblposts p 
        JOIN tblcategory c ON p.CategoryId = c.id 
        JOIN tblsubcategory s ON p.SubCategoryId = s.SubCategoryId 
        WHERE p.id = ?
    ");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();
}

if (!$post) {
    header("Location: manage-posts.php");
    exit();
}

$categories_result = $conn->query("SELECT * FROM tblcategory");
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

$subcategories = [];
$stmt = $conn->prepare("SELECT * FROM tblsubcategory WHERE CategoryId = ?");
$stmt->bind_param("i", $post['CategoryId']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $subcategories[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $postTitle = $_POST['post_title'];
    $categoryId = $_POST['category'];
    $subCategoryId = $_POST['sub_category'];
    $postDetails = $_POST['post_details'];
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    $postImage = $post['PostImage'];
    if (isset($_FILES['post_image']) && $_FILES['post_image']['error'] == 0) {
        $uploadDir = UPLOAD_DIR;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        if ($postImage && file_exists($uploadDir . $postImage)) {
            unlink($uploadDir . $postImage);
        }
        
        $fileName = time() . '_' . basename($_FILES['post_image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['post_image']['tmp_name'], $targetPath)) {
            $postImage = $fileName;
        }
    }
    
    $stmt = $conn->prepare("UPDATE tblposts SET PostTitle = ?, CategoryId = ?, SubCategoryId = ?, PostDetails = ?, PostImage = ?, IsActive = ? WHERE id = ?");
    $stmt->bind_param("siissii", $postTitle, $categoryId, $subCategoryId, $postDetails, $postImage, $isActive, $postId);
    
    if ($stmt->execute()) {
        $success = "تم تحديث الخبر بنجاح";
        $stmt = $conn->prepare("
            SELECT p.*, c.CategoryName, s.SubcategoryName 
            FROM tblposts p 
            JOIN tblcategory c ON p.CategoryId = c.id 
            JOIN tblsubcategory s ON p.SubCategoryId = s.SubCategoryId 
            WHERE p.id = ?
        ");
        $stmt->bind_param("i", $postId);
        $stmt->execute();
        $result = $stmt->get_result();
        $post = $result->fetch_assoc();
    } else {
        $error = "حدث خطأ أثناء تحديث الخبر";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل خبر - نظام إدارة الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                <h2>تعديل خبر</h2>
                <div class="user-info">
                    <span>مرحباً, <?php echo $_SESSION['username']; ?></span>
                </div>
            </div>

            <div class="content">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="post_title" class="form-label">عنوان الخبر</label>
                                <input type="text" class="form-control" id="post_title" name="post_title" value="<?php echo $post['PostTitle']; ?>" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">التصنيف الرئيسي</label>
                                        <select class="form-select" id="category" name="category" required>
                                            <option value="">اختر التصنيف</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo $category['id']; ?>" <?php echo $category['id'] == $post['CategoryId'] ? 'selected' : ''; ?>>
                                                    <?php echo $category['CategoryName']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sub_category" class="form-label">التصنيف الفرعي</label>
                                        <select class="form-select" id="sub_category" name="sub_category" required>
                                            <option value="">اختر التصنيف الفرعي</option>
                                            <?php foreach ($subcategories as $subcategory): ?>
                                                <option value="<?php echo $subcategory['SubCategoryId']; ?>" <?php echo $subcategory['SubCategoryId'] == $post['SubCategoryId'] ? 'selected' : ''; ?>>
                                                    <?php echo $subcategory['SubcategoryName']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="post_details" class="form-label">تفاصيل الخبر</label>
                                <textarea class="form-control" id="post_details" name="post_details" rows="5" required><?php echo $post['PostDetails']; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="post_image" class="form-label">صورة الخبر</label>
                                <input type="file" class="form-control" id="post_image" name="post_image" accept="image/*">
                                <?php if ($post['PostImage']): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo UPLOAD_DIR . $post['PostImage']; ?>" alt="صورة الخبر" width="100">
                                        <p class="text-muted">الصورة الحالية</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" <?php echo $post['IsActive'] == 1 ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_active">خبر فعال</label>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">تحديث الخبر</button>
                                <a href="manage-posts.php" class="btn btn-secondary">تراجع</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        $('#category').change(function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: 'get_subcategories.php?category_id=' + categoryId,
                    type: 'GET',
                    success: function(data) {
                        $('#sub_category').html('<option value="">اختر التصنيف الفرعي</option>');
                        $.each(data