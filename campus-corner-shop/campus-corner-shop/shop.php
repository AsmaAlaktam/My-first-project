<?php
include "includes/header.php";

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

if (isset($_POST['add_item'])) {
    $item_id = (int)$_POST['item_id'];

    $found = $conn->query("
        SELECT * FROM basket_lines 
        WHERE member_id=$member_id AND item_id=$item_id
    ");

    if ($found->num_rows > 0) {
        $conn->query("
            UPDATE basket_lines 
            SET amount = amount + 1 
            WHERE member_id=$member_id AND item_id=$item_id
        ");
    } else {
        $conn->query("
            INSERT INTO basket_lines(member_id, item_id, amount)
            VALUES($member_id, $item_id, 1)
        ");
    }

    header("Location: cart.php");
    exit();
}

$category = "";
if (isset($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
}

if ($category != "") {
    $items = $conn->query("SELECT * FROM shelf_items WHERE item_group='$category'");
} else {
    $items = $conn->query("SELECT * FROM shelf_items");
}

$groups = $conn->query("SELECT DISTINCT item_group FROM shelf_items");
?>

<h2>Browse products</h2>
<p>Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?>. Choose something for your cart.</p>

<div class="soft-section">
    <strong>Categories:</strong>
    <a class="small-btn" href="shop.php">All</a>

    <?php while ($g = $groups->fetch_assoc()) { ?>
        <a class="small-btn" href="shop.php?category=<?php echo urlencode($g['item_group']); ?>">
            <?php echo htmlspecialchars($g['item_group']); ?>
        </a>
    <?php } ?>
</div>

<br>

<div class="product-grid">
    <?php while ($item = $items->fetch_assoc()) { ?>
        <div class="product-card">
            <img src="<?php echo htmlspecialchars($item['item_photo']); ?>" alt="product">

            <div class="product-info">
                <span class="tag"><?php echo htmlspecialchars($item['item_group']); ?></span>
                <h3><?php echo htmlspecialchars($item['item_title']); ?></h3>
                <p><?php echo htmlspecialchars($item['item_note']); ?></p>
                <p class="price"><?php echo number_format($item['item_price'], 2); ?> SAR</p>

                <form method="POST">
                    <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                    <button type="submit" name="add_item">Add to Cart</button>
                </form>
            </div>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
