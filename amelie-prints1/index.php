<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/functions.php';
$title='Dashboard';
$today=date('Y-m-d');
$stats=[];
$stats['orders']=$pdo->prepare("SELECT COUNT(*) n FROM orders WHERE DATE(order_date)=?");
$stats['orders']->execute([$today]); $todayOrders=$stats['orders']->fetch()['n'];
$pending=$pdo->query("SELECT COUNT(*) n FROM orders WHERE status NOT IN ('Delivered','Cancelled')")->fetch()['n'];
$low=$pdo->query("SELECT COUNT(*) n FROM product_variants WHERE is_active=1 AND stock_quantity<=reorder_point")->fetch()['n'];
$rev=$pdo->prepare("SELECT COALESCE(SUM(final_amount),0) n FROM orders WHERE DATE(order_date)=?"); $rev->execute([$today]); $todayRevenue=$rev->fetch()['n'];
$out=$pdo->query("SELECT COALESCE(SUM(balance_due),0) n FROM orders WHERE balance_due>0 AND status<>'Cancelled'")->fetch()['n'];
$ready=$pdo->query("SELECT COUNT(*) n FROM orders WHERE status='Ready for Collection'")->fetch()['n'];
$recent=$pdo->query("SELECT o.*,c.name customer FROM orders o JOIN customers c ON c.id=o.customer_id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
$lowItems=$pdo->query("SELECT p.name,v.size,v.color,v.stock_quantity,v.reorder_point FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.is_active=1 AND v.stock_quantity<=v.reorder_point ORDER BY v.stock_quantity LIMIT 8")->fetchAll();
include __DIR__.'/templates/header.php';
?>
<h2>Welcome to Amelie Prints Management System</h2>
<div class="row g-3 my-2">
<?php foreach([['Today’s Orders',$todayOrders,'primary'],['Pending Orders',$pending,'warning'],['Low Stock Items',$low,'danger'],['Today’s Revenue',money($todayRevenue),'success'],['Outstanding Payments',money($out),'danger'],['Ready for Collection',$ready,'info']] as $s): ?>
<div class="col-6 col-xl-2"><div class="card stat p-3 h-100"><small><?=$s[0]?></small><h4 class="mt-2 mb-0"><?=$s[1]?></h4></div></div>
<?php endforeach; ?>
</div>
<div class="row g-4 mt-1">
<div class="col-lg-8"><div class="card p-3"><div class="d-flex justify-content-between"><h5>Recent Orders</h5><a href="<?=BASE_URL?>/modules/orders/index.php">View all</a></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><?=e($r['order_number'])?></td><td><?=e($r['customer'])?></td><td><span class="badge bg-secondary"><?=e($r['status'])?></span></td><td><?=money($r['final_amount'])?></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<div class="col-lg-4"><div class="card p-3"><h5>Low Stock</h5><?php foreach($lowItems as $i): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?=e($i['name'])?> <small><?=e($i['size'].' '.$i['color'])?></small></span><strong class="text-danger"><?=e($i['stock_quantity'])?></strong></div><?php endforeach; ?></div></div>
</div>
<div class="mt-4"><a class="btn btn-brand me-2" href="<?=BASE_URL?>/modules/orders/create.php">New Order</a><a class="btn btn-outline-secondary me-2" href="<?=BASE_URL?>/modules/inventory/index.php">Add Stock</a><a class="btn btn-outline-secondary" href="<?=BASE_URL?>/modules/reports/index.php">View Reports</a></div>
<?php include __DIR__.'/templates/footer.php'; ?>
