<?php
require_once __DIR__.'/../../config/database.php'; require_once __DIR__.'/../../includes/functions.php';
$title='Production'; require_login();
$rows=$pdo->query("SELECT o.id,o.order_number,o.delivery_deadline,o.priority,o.status,c.name customer FROM orders o JOIN customers c ON c.id=o.customer_id WHERE o.status NOT IN ('Delivered','Cancelled') ORDER BY o.delivery_deadline IS NULL,o.delivery_deadline")->fetchAll();
include __DIR__.'/../../templates/header.php';?>
<h2>Production Dashboard</h2><div class="card p-3"><div class="table-responsive"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Stage</th><th>Deadline</th><th>Priority</th><th></th></tr></thead><tbody><?php foreach($rows as $r):?><tr class="<?=($r['delivery_deadline'] && $r['delivery_deadline']<date('Y-m-d')?'table-danger':'')?>"><td><?=e($r['order_number'])?></td><td><?=e($r['customer'])?></td><td><?=e($r['status'])?></td><td><?=e($r['delivery_deadline'])?></td><td><?=e($r['priority'])?></td><td><a class="btn btn-sm btn-outline-primary" href="../orders/view.php?id=<?=$r['id']?>">Open</a></td></tr><?php endforeach;?></tbody></table></div></div>
<?php include __DIR__.'/../../templates/footer.php'; ?>
