<?php
require_once __DIR__.'/../../config/database.php'; require_once __DIR__.'/../../includes/functions.php';
$title='Reports'; require_roles(['Admin','Manager']);
$from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
$s=$pdo->prepare("SELECT DATE(order_date) day,COUNT(*) orders,COALESCE(SUM(final_amount),0) revenue FROM orders WHERE DATE(order_date) BETWEEN ? AND ? AND status<>'Cancelled' GROUP BY DATE(order_date) ORDER BY day");$s->execute([$from,$to]);$daily=$s->fetchAll();
$s=$pdo->prepare("SELECT p.name,SUM(oi.quantity) qty,SUM(oi.total_price) sales FROM order_items oi JOIN orders o ON o.id=oi.order_id JOIN product_variants v ON v.id=oi.product_variant_id JOIN products p ON p.id=v.product_id WHERE DATE(o.order_date) BETWEEN ? AND ? AND o.status<>'Cancelled' GROUP BY p.id ORDER BY sales DESC");$s->execute([$from,$to]);$products=$s->fetchAll();include __DIR__.'/../../templates/header.php';?>
<h2>Reports</h2><form class="row g-2 mb-3"><div class="col-md-4"><input type="date" class="form-control" name="from" value="<?=e($from)?>"></div><div class="col-md-4"><input type="date" class="form-control" name="to" value="<?=e($to)?>"></div><div class="col-md-4"><button class="btn btn-brand">Run Report</button></div></form>
<div class="card p-3 mb-4"><h5>Daily Sales</h5><table class="table"><thead><tr><th>Date</th><th>Orders</th><th>Revenue</th></tr></thead><tbody><?php foreach($daily as $r):?><tr><td><?=$r['day']?></td><td><?=$r['orders']?></td><td><?=money($r['revenue'])?></td></tr><?php endforeach;?></tbody></table></div>
<div class="card p-3"><h5>Sales by Product</h5><table class="table"><thead><tr><th>Product</th><th>Quantity</th><th>Sales</th></tr></thead><tbody><?php foreach($products as $r):?><tr><td><?=e($r['name'])?></td><td><?=$r['qty']?></td><td><?=money($r['sales'])?></td></tr><?php endforeach;?></tbody></table></div>
<?php include __DIR__.'/../../templates/footer.php'; ?>
