<?php
require_once __DIR__.'/../../config/database.php'; require_once __DIR__.'/../../includes/functions.php';
$title='New Order'; require_roles(['Admin','Manager','Staff']);
$customers=$pdo->query("SELECT id,name,phone FROM customers WHERE is_active=1 ORDER BY name")->fetchAll();
$variants=$pdo->query("SELECT v.id,v.stock_quantity,p.name,v.size,v.color,v.sku,v.cost_per_unit FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.is_active=1 ORDER BY p.name,v.size")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $customer=(int)$_POST['customer_id']; $items=$_POST['variant_id']??[];$qtys=$_POST['qty']??[];$prices=$_POST['price']??[];
 if(!$customer || !$items){flash('danger','Select a customer and at least one item.');redirect('create.php');}
 $pdo->beginTransaction();
 try{
  $orderNo=next_number($pdo,'orders','order_number','ORD');
  $total=0;foreach($items as $i=>$vid){$q=max(1,(int)($qtys[$i]??0));$p=max(0,(float)($prices[$i]??0));$total+=$q*$p;}
  $discount=max(0,(float)$_POST['discount']);$tax=max(0,(float)$_POST['tax']);$final=max(0,$total-$discount+$tax);$deposit=max(0,(float)$_POST['deposit']);
  $design=upload_design('design_file');
  $stmt=$pdo->prepare("INSERT INTO orders(order_number,customer_id,delivery_deadline,status,priority,total_amount,discount_amount,tax_amount,final_amount,deposit_paid,balance_due,payment_status,design_file,design_notes,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
  $stmt->execute([$orderNo,$customer,$_POST['deadline']?:null,'Design Pending',$_POST['priority'],$total,$discount,$tax,$final,$deposit,max(0,$final-$deposit),$deposit>=$final?'Fully Paid':($deposit>0?'Deposit Paid':'Unpaid'),$design,trim($_POST['design_notes']),current_user()['id']]);
  $oid=$pdo->lastInsertId();
  foreach($items as $i=>$vid){$q=max(1,(int)($qtys[$i]??0));$p=max(0,(float)($prices[$i]??0));$pdo->prepare("INSERT INTO order_items(order_id,product_variant_id,quantity,unit_price,total_price,status) VALUES(?,?,?,?,?,?)")->execute([$oid,$vid,$q,$p,$q*$p,'Pending']);}
  $pdo->commit();audit($pdo,'Create','Order',(int)$oid,$orderNo);flash('success',"Order $orderNo created.");redirect('view.php?id='.$oid);
 }catch(Throwable $e){$pdo->rollBack();flash('danger','Could not create order: '.$e->getMessage());redirect('create.php');}
}
include __DIR__.'/../../templates/header.php';?>
<h2>New Order</h2><form method="post" enctype="multipart/form-data" id="orderForm"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="card p-3 mb-3"><div class="row g-3"><div class="col-md-6"><label>Customer</label><select class="form-select" name="customer_id" required><option value="">Select</option><?php foreach($customers as $c):?><option value="<?=$c['id']?>" <?=($_GET['customer_id']??'')==$c['id']?'selected':''?>><?=e($c['name'].' - '.$c['phone'])?></option><?php endforeach;?></select></div><div class="col-md-3"><label>Deadline</label><input type="date" class="form-control" name="deadline"></div><div class="col-md-3"><label>Priority</label><select class="form-select" name="priority"><option>Normal</option><option>Urgent</option></select></div></div></div>
<div class="card p-3 mb-3"><h5>Items</h5><div id="items"></div><button type="button" class="btn btn-outline-secondary" onclick="addItem()">+ Add item</button><hr><div class="row"><div class="col-md-4"><label>Discount</label><input class="form-control" type="number" step=".01" name="discount" value="0"></div><div class="col-md-4"><label>Tax</label><input class="form-control" type="number" step=".01" name="tax" value="0"></div><div class="col-md-4"><label>Deposit</label><input class="form-control" type="number" step=".01" name="deposit" value="0"></div></div></div>
<div class="card p-3 mb-3"><label>Design file (JPG, PNG, PDF, AI, PSD; max 10MB)</label><input type="file" class="form-control" name="design_file"><label class="mt-2">Design notes</label><textarea class="form-control" name="design_notes"></textarea></div><button class="btn btn-brand">Create Order</button></form>
<script>
const variants=<?=json_encode($variants)?>;
function addItem(){let i=document.createElement('div');i.className='row g-2 mb-2 item';i.innerHTML='<div class="col-md-6"><select class="form-select" name="variant_id[]" required>'+variants.map(v=>`<option value="${v.id}">${v.name} - ${v.size}/${v.color} (${v.sku}) [stock ${v.stock_quantity}]</option>`).join('')+'</select></div><div class="col-md-2"><input class="form-control" type="number" min="1" name="qty[]" value="1"></div><div class="col-md-3"><input class="form-control" type="number" step=".01" min="0" name="price[]" value="0"></div><div class="col-md-1"><button type="button" class="btn btn-outline-danger" onclick="this.closest(\'.item\').remove()">×</button></div>';document.getElementById('items').appendChild(i)}
addItem();
</script>
<?php include __DIR__.'/../../templates/footer.php'; ?>
