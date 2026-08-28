<?php
require_once __DIR__.'/../../config/database.php'; require_once __DIR__.'/../../includes/functions.php';
$title='Finance'; require_roles(['Admin','Manager']);
$orders=$pdo->query("SELECT COUNT(*) orders,COALESCE(SUM(final_amount),0) sales,COALESCE(SUM(balance_due),0) receivable FROM orders WHERE status<>'Cancelled'")->fetch();
$expenses=$pdo->query("SELECT COALESCE(SUM(amount),0) total FROM expenses")->fetch()['total'];
$invoices=$pdo->query("SELECT * FROM customer_invoices ORDER BY created_at DESC LIMIT 50")->fetchAll();
include __DIR__.'/../../templates/header.php';?>
<h2>Financial Management</h2><div class="row g-3"><div class="col-md-4"><div class="card p-3"><small>Sales</small><h3><?=money($orders['sales'])?></h3></div></div><div class="col-md-4"><div class="card p-3"><small>Outstanding</small><h3><?=money($orders['receivable'])?></h3></div></div><div class="col-md-4"><div class="card p-3"><small>Expenses</small><h3><?=money($expenses)?></h3></div></div></div>
<div class="card p-3 mt-4"><h5>Recent Invoices</h5><table class="table"><thead><tr><th>Invoice</th><th>Order</th><th>Total</th><th>Balance</th><th>Status</th></tr></thead><tbody><?php foreach($invoices as $i):?><tr><td><?=e($i['invoice_number'])?></td><td><?=e($i['order_id'])?></td><td><?=money($i['total_amount'])?></td><td><?=money($i['balance_due'])?></td><td><?=e($i['status'])?></td></tr><?php endforeach;?></tbody></table></div>
<?php include __DIR__.'/../../templates/footer.php'; ?>
