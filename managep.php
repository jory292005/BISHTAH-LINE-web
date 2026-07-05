
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if (file_exists('db.php')) {
    include 'db.php';
} else {
    die("Error: db.php not found.");
}

$success_action = false;

/* --- Delete Logic --- */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $get_img = mysqli_query($conn, "SELECT image FROM abayas WHERE id = $id");
    if ($get_img && mysqli_num_rows($get_img) > 0) {
        $img_data = mysqli_fetch_assoc($get_img);
        if (!empty($img_data['image']) && file_exists("uploads/" . $img_data['image'])) {
            unlink("uploads/" . $img_data['image']);
        }
        mysqli_query($conn, "DELETE FROM abayas WHERE id = $id");
    }
    header("Location: managep.php");
    exit();
}

/* --- Edit Mode Logic --- */
$edit_mode  = false;
$edit_id    = 0;
$edit_name = ''; $edit_price = ''; $edit_desc = ''; $edit_tag = '';

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id   = (int)$_GET['edit'];
    $edit_res  = mysqli_query($conn, "SELECT * FROM abayas WHERE id = $edit_id");
    if ($edit_res && mysqli_num_rows($edit_res) > 0) {
        $edit_data = mysqli_fetch_assoc($edit_res);
        $edit_name  = $edit_data['name'];
        $edit_price = $edit_data['price'];
        $edit_desc  = $edit_data['description'] ?? '';
        $edit_tag   = $edit_data['tag'] ?? '';
    }
}

/* --- Add / Update Logic --- */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = mysqli_real_escape_string($conn, $_POST['abaya_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $desc  = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $tag   = mysqli_real_escape_string($conn, $_POST['tag'] ?? '');

    if (isset($_POST['update_product'])) {
        $id = (int)$_POST['product_id'];
        mysqli_query($conn, "UPDATE abayas SET name='$name', price='$price', description='$desc', tag='$tag' WHERE id=$id");
        if (!empty($_FILES['abaya_photo']['name'])) {
            $img1 = basename($_FILES['abaya_photo']['name']);
            move_uploaded_file($_FILES['abaya_photo']['tmp_name'], "uploads/" . $img1);
            mysqli_query($conn, "UPDATE abayas SET image='$img1' WHERE id=$id");
        }
        header("Location: managep.php");
        exit();
    } elseif (isset($_POST['add_product'])) {
        $img1 = basename($_FILES['abaya_photo']['name']);
        if (move_uploaded_file($_FILES['abaya_photo']['tmp_name'], "uploads/" . $img1)) {
            $img1_e = mysqli_real_escape_string($conn, $img1);
            mysqli_query($conn, "INSERT INTO abayas (name, price, image, description, tag) VALUES ('$name', '$price', '$img1_e', '$desc', '$tag')");
            $success_action = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | BISHTAH LINE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alyamama:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style1.css">
</head>
<body>

<input type="checkbox" id="menu-toggle">

<!-- ===== SUCCESS MODAL ===== -->
<div id="successModal" class="admin-manage-modal-overlay <?php echo $success_action ? 'open' : ''; ?>">
    <div class="admin-manage-modal-box">
        <div class="admin-manage-icon-success"><i class="fas fa-check-circle"></i></div>
        <h2 style="font-family:'Playfair Display',serif;">Success! ✨</h2>
        <p>Operation completed successfully.</p>
        <button class="admin-manage-btn-modal admin-manage-btn-continue"
                onclick="window.location='managep.php'">Continue</button>
    </div>
</div>

<!-- ===== DELETE MODAL ===== -->
<div id="deleteModal" class="admin-manage-modal-overlay">
    <div class="admin-manage-modal-box admin-manage-delete-style">
        <div class="admin-manage-icon-delete"><i class="fas fa-exclamation-circle"></i></div>
        <h2 style="font-family:'Playfair Display',serif;">Wait a second! ✋</h2>
        <p>Are you sure you want to remove this piece from your collection?</p>
        <div style="margin-top:25px;">
            <button class="admin-manage-btn-modal admin-manage-btn-cancel"
                    onclick="closeDeleteModal()">No, Keep it</button>
            <a id="confirmDeleteBtn" href="#"
               class="admin-manage-btn-modal admin-manage-btn-confirm-delete">Yes, Delete</a>
        </div>
    </div>
</div>

<!-- ===== HEADER ===== -->
<header class="store-header">
    <div class="header-left">
        <a href="cartp.php" class="icon-btn"><i class="fa-solid fa-cart-shopping"></i></a>
        <a href="wishListp.php" class="icon-btn"><i class="fa-solid fa-heart"></i></a>
    </div>
    <div class="header-center">
        <h1>BISHTAH LINE</h1>
        <p>Manage Products</p>
    </div>
    <div class="header-right">
        <label for="menu-toggle" class="menu-icon"><i class="fa-solid fa-bars"></i></label>
    </div>
</header>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <label for="menu-toggle" class="close-btn"><i class="fa-solid fa-xmark"></i></label>
    <div class="profile-section">
        <img src="userr.png" class="profile-img">
        <div class="username">Admin</div>
    </div>
    <div class="sidebar-links">
        <hr><a href="admin_home.php">Home</a>
        <hr><a href="we.php">All Abayas</a>
        <hr><a href="admin_orders.php">Manage Orders</a>
        <hr><a href="managep.php">Manage Products</a><hr>
    </div>
    <div class="logout-section">
        <a href="logout.php" class="logout-btn">Log Out</a>
    </div>
</div>

<label for="menu-toggle" class="overlay"></label>

<!-- ===== PAGE CONTENT ===== -->
<div class="admin-manage-container">

    <!-- ===== FORM CARD ===== -->
    <div class="admin-manage-card">
        <h2 style="font-family:'Playfair Display',serif; margin-top:0;">
            <?php echo $edit_mode ? 'Edit Abaya' : 'Add New Abaya'; ?>
        </h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?php echo $edit_id; ?>">
            <div class="admin-manage-form-grid">

                <div class="admin-manage-field-wrap">
                    <label>Abaya Name</label>
                    <input class="admin-manage-input" type="text" name="abaya_name"
                           placeholder="Name"
                           value="<?php echo htmlspecialchars($edit_name); ?>" required>
                </div>

                <div class="admin-manage-field-wrap">
                    <label>Price (SAR)</label>
                    <input class="admin-manage-input" type="number" name="price"
                           step="0.01"
                           value="<?php echo htmlspecialchars($edit_price); ?>" required>
                </div>

                <div class="admin-manage-field-wrap">
                    <label>Tag</label>
                    <select class="admin-manage-input" name="tag" required>
                        <option value="">Select Status</option>
                        <option value="New" <?php if($edit_tag=='New') echo 'selected'; ?>>New Collection</option>
                        <option value="Old" <?php if($edit_tag=='Old') echo 'selected'; ?>>Old Collection</option>
                    </select>
                </div>

                <div class="admin-manage-field-wrap">
                    <label>Product Photo</label>
                    <input class="admin-manage-input" type="file" name="abaya_photo">
                </div>

                <div class="admin-manage-field-wrap admin-manage-full">
                    <label>Description</label>
                    <textarea class="admin-manage-input" name="description"
                              placeholder="Describe the abaya details..."
                              rows="3"><?php echo htmlspecialchars($edit_desc); ?></textarea>
                </div>

            </div>
            <button type="submit"
                    name="<?php echo $edit_mode ? 'update_product' : 'add_product'; ?>"
                    class="admin-manage-btn-submit">
                + <?php echo $edit_mode ? 'Save Changes' : 'Add to Collection'; ?>
            </button>
        </form>
    </div>

    <!-- ===== TABLE CARD ===== -->
    <div class="admin-manage-card">
        <div class="admin-manage-search-row">
            <input type="text" id="q" placeholder="Search by name..."
                   class="admin-manage-search-input">
            <select id="f" class="admin-manage-select">
                <option value="">All Tags</option>
                <option value="New">New</option>
                <option value="Old">Old</option>
            </select>
            <button class="admin-manage-btn-search" onclick="filterTable()">Search</button>
            <a href="managep.php" class="admin-manage-btn-reset">Reset</a>
        </div>

        <table class="admin-manage-table">
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Product Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="inventoryBody">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM abayas ORDER BY id DESC");
                if ($res && mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr class='item-row'
                                  data-name='".strtolower($row['name'])."'
                                  data-tag='{$row['tag']}'>
                            <td>
                                <img src='uploads/{$row['image']}'
                                     class='admin-manage-img-preview'
                                     onerror=\"this.src='https://via.placeholder.com/50x65'\">
                            </td>
                            <td style='font-weight:600;'>".htmlspecialchars($row['name'])."</td>
                            <td style='color:#555; max-width:250px;'>".htmlspecialchars($row['description'])."</td>
                            <td style='font-weight:600;'>{$row['price']} SAR</td>
                            <td>
                                <span class='admin-manage-tag-badge'>{$row['tag']}</span>
                            </td>
                            <td>
                                <a href='?edit={$row['id']}' class='admin-manage-edit-link'>
                                    <i class='fas fa-edit'></i>
                                </a>
                                <a href='javascript:void(0)'
                                   onclick='openDeleteModal({$row['id']})'
                                   class='admin-manage-delete-link'>
                                    <i class='fas fa-trash-alt'></i>
                                </a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='admin-manage-no-results'>
                            No items found! Why not add a beautiful new piece to your collection?
                          </td></tr>";
                }
                ?>
                <tr id="searchEmptyMsg" style="display:none;">
                    <td colspan="6" class="admin-manage-no-results">
                        No items found! Why not add a beautiful new piece to your collection?
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div><!-- end container -->

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-links">
            <a href="https://www.instagram.com/bishtah_line" target="_blank">
                <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="contactp.php">Contact us</a>
        </div>
        <p class="copyright">© 2026 All rights reserved</p>
    </div>
</footer>

<script>
function filterTable() {
    let q = document.getElementById('q').value.toLowerCase();
    let f = document.getElementById('f').value;
    let rows = document.querySelectorAll('.item-row');
    let visibleCount = 0;

    rows.forEach(row => {
        let name = row.getAttribute('data-name');
        let tag  = row.getAttribute('data-tag');
        if (name.includes(q) && (f === "" || tag === f)) {
            row.style.display = "";
            visibleCount++;
        } else {
            row.style.display = "none";
        }
    });

    document.getElementById('searchEmptyMsg').style.display =
        (visibleCount === 0 && rows.length > 0) ? "" : "none";
}

function openDeleteModal(id) {
    document.getElementById('confirmDeleteBtn').href = '?delete=' + id;
    document.getElementById('deleteModal').classList.add('open');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
}
</script>

</body>
</html>
