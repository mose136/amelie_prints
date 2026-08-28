<?php
require_once __DIR__.'/../../config/database.php'; require_once __DIR__.'/../../includes/functions.php';
$title='Orders'; require_login();$q=trim($_GET['q']??'');$status=$_GET['status']??'';
$sql="SELECT o.*,c.name customer FROM orders o JOIN customers c ON c.id=o.customer_id WHERE 1=1";$args=[];
if($q){$sql.=" AND (o.order_number LIKE ? OR c.name LIKE ?)";$args[]="%$q%";$args[]="%$q%";}if($status){$sql.=" AND o.status=?";$args[]=$status;}
$sql.=" ORDER BY o.created_at DESC LIMIT 100";$s=$pdo->prepare($sql);$s->execute($args);$rows=$s->fetchAll();include __DIR__.'/../../templates/header.php';?>
<div class="d-flex justify-content-between mb-3"><h2>Orders</h2><a class="btn btn-brand" href="create.php">New Order</a></div>
<form class="row g-2 mb-3"><div class="col-md-6"><input class="form-control" name="q" value="<?=e($q)?>" placeholder="Order number or customer"></div><div class="col-md-4"><select class="form-select" name="status"><option value="">All statuses</option><?php foreach(['Draft','Design Pending','Design Approved','Prepress','Printing','Finishing','QC','Ready for Collection','Delivered','Cancelled'] as $x):?><option <?=$status===$x?'selected':''?>><?=$x?></option><?php endforeach;?></select></div><div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div></form>
<div class="card p-3"><div class="table-responsive"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Deadline</th><th>Status</th><th>Total</th><th>Balance</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><a href="view.php?id=<?=$r['id']?>"><?=e($r['order_number'])?></a></td><td><?=e($r['customer'])?></td><td><?=e($r['delivery_deadline'])?></td><td><?=e($r['status'])?></td><td><?=money($r['final_amount'])?></td><td><?=money($r['balance_due'])?></td></tr><?php endforeach;?></tbody></table></div></div>
<?php include __DIR__.'/../../templates/footer.php'; ?>
