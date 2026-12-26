<?php
require_once __DIR__ . '/../../../includes/db.php'; require_once __DIR__ . '/../../../includes/auth.php'; require_role('admin');
$days=[1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'];
$schedules=$pdo->query('SELECT s.id,u.full_name,s.day_of_week,s.start_time,s.end_time,s.slot_minutes FROM doctor_schedules s JOIN doctors d ON d.id=s.doctor_id JOIN users u ON u.id=d.user_id ORDER BY u.full_name,s.day_of_week')->fetchAll();
$pageTitle='Doctor schedules'; require __DIR__ . '/../../../includes/header.php'; ?>
<div class="page-head"><h1>Doctor schedules</h1><a class="btn btn-primary" href="create.php">+ Add schedule</a></div>
<table class="table"><tr><th>Doctor</th><th>Day</th><th>Start</th><th>End</th><th>Slot</th><th>Actions</th></tr>
<?php foreach($schedules as $s): ?><tr><td><?=e($s['full_name'])?></td><td><?=e($days[(int)$s['day_of_week']]??'Unknown')?></td><td><?=e(substr($s['start_time'],0,5))?></td><td><?=e(substr($s['end_time'],0,5))?></td><td><?=e($s['slot_minutes'])?> min</td><td class="row-actions"><a class="btn btn-light btn-sm" href="edit.php?id=<?=(int)$s['id']?>">Edit</a><form class="inline" method="post" action="delete.php" onsubmit="return confirm('Delete this working day?')"><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)$s['id']?>"><button class="btn btn-light btn-sm">Delete</button></form></td></tr><?php endforeach; ?>
<?php if(!$schedules): ?><tr><td colspan="6" class="muted">No schedules have been added.</td></tr><?php endif; ?></table>
<?php require __DIR__ . '/../../../includes/footer.php'; ?>
