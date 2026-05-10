<?php
include "includes/header.php";

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

if (isset($_POST['update_line'])) {
    $line_id = (int)$_POST['line_id'];
    $amount = (int)$_POST['amount'];

    if ($amount > 0 && $amount <= 9) {
        $conn->query("
            UPDATE basket_lines 
            SET amount=$amount 
            WHERE line_id=$line_id AND member_id=$member_id
        ");
    }

    header("Location: cart.php");
    exit();
}

if (isset($_GET['remove'])) {
    $line_id = (int)$_GET['remove'];

    $conn->query("
        DELETE FROM basket_lines 
        WHERE line_id=$line_id AND member_id=$member_id
    ");

    header("Location: cart.php");
    exit();
}

if (isset($_POST['place_order'])) {
    $cartRows = $conn->query("
        SELECT b.amount, s.item_price
        FROM basket_lines b
        JOIN shelf_items s ON b.item_id = s.item_id
        WHERE b.member_id=$member_id
    ");

    $total = 0;

    while ($c = $cartRows->fetch_assoc()) {
        $total += $c['amount'] * $c['item_price'];
    }

    if ($total > 0) {
        $conn->query("
            INSERT INTO buy_records(member_id, order_total)
            VALUES($member_id, $total)
        ");

        $conn->query("DELETE FROM basket_lines WHERE member_id=$member_id");

        header("Location: history.php");
        exit();
    }
}

$cart = $conn->query("
    SELECT b.line_id, b.amount, s.item_title, s.item_price, s.item_group
    FROM basket_lines b
    JOIN shelf_items s ON b.item_id = s.item_id
    WHERE b.member_id=$member_id
");
?>

<script src="js/cartCheck.js"></script>

<h2>My shopping cart</h2>

<div class="table-box">
    <table>
        <tr>
            <th>Product</th>
            <th>Group</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>

        <?php
        $grandTotal = 0;

        if ($cart->num_rows == 0) {
            echo "<tr><td colspan='6'>Your cart is empty.</td></tr>";
        }

        while ($row = $cart->fetch_assoc()) {
            $sub = $row['amount'] * $row['item_price'];
            $grandTotal += $sub;
            $formId = "cartForm" . $row['line_id'];
        ?>
            <tr>
                <td><?php echo htmlspecialchars($row['item_title']); ?></td>
                <td><?php echo htmlspecialchars($row['item_group']); ?></td>
                <td><?php echo number_format($row['item_price'], 2); ?> SAR</td>
                <td>
                    <form id="<?php echo $formId; ?>" method="POST" onsubmit="return checkCartAmount('<?php echo $formId; ?>')">
                        <input type="hidden" name="line_id" value="<?php echo $row['line_id']; ?>">
                        <input type="number" name="amount" value="<?php echo $row['amount']; ?>" min="1" max="9">
                        <button type="submit" name="update_line">Update</button>
                    </form>
                </td>
                <td><?php echo number_format($sub, 2); ?> SAR</td>
                <td>
                    <a class="delete-link" href="cart.php?remove=<?php echo $row['line_id']; ?>">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>

        <tr>
            <td colspan="4" class="total-row">Total</td>
            <td colspan="2" class="total-row"><?php echo number_format($grandTotal, 2); ?> SAR</td>
        </tr>
    </table>

    <br>

    <?php if ($grandTotal > 0) { ?>
        <form method="POST" onsubmit="return askBeforeOrder()">
            <button type="submit" name="place_order">Place Order</button>
        </form>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
