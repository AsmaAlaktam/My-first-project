<?php
include "includes/header.php";

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

$orders = $conn->query("
    SELECT * FROM buy_records
    WHERE member_id=$member_id
    ORDER BY ordered_at DESC
");
?>

<h2>Order history</h2>

<div class="table-box">
    <table>
        <tr>
            <th>Order No.</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php if ($orders->num_rows == 0) { ?>
            <tr>
                <td colspan="4">No orders placed yet.</td>
            </tr>
        <?php } ?>

        <?php while ($order = $orders->fetch_assoc()) { ?>
            <tr>
                <td>#<?php echo $order['record_id']; ?></td>
                <td><?php echo number_format($order['order_total'], 2); ?> SAR</td>
                <td><?php echo htmlspecialchars($order['order_status']); ?></td>
                <td><?php echo $order['ordered_at']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include "includes/footer.php"; ?>
