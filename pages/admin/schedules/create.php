<?php
require_once __DIR__ . '/../../../includes/db.php'; require_once __DIR__ . '/../../../includes/auth.php'; require_role('admin');
$doctors=$pdo->query("SELECT d.id,u.full_name FROM doctors d JOIN users u ON u.id=d.user_id WHERE u.is_active=1 ORDER BY u.full_name")->fetchAll();
$days=[1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday']; $errors=[];
$old=['doctor_id'=>'','day_of_week'=>'','start_time'=>'09:00','end_time'=>'17:00','slot_minutes'=>'20'];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();foreach($old as $k=>$v)$old[$k]=trim($_POST[$k]??'');
$doctorId=(int)$old['doctor_id'];$day=(int)$old['day_of_week'];$slot=(int)$old['slot_minutes'];
if(!in_array($doctorId,array_map('intval',array_column($doctors,'id')),true))$errors[]='Choose an active doctor.';
if(!isset($days[$day]))$errors[]='Choose a valid day.';
if(!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/',$old['start_time'])||!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/',$old['end_time'])||$old['start_time'] >= $old['end_time'])$errors[]='Start time must be earlier than end time.';
if(!in_array($slot,[10,15,20,30,45,60],true))$errors[]='Choose a slot length from the list.';
if(!$errors){$q=$pdo->prepare('SELECT id FROM doctor_schedules WHERE doctor_id=? AND day_of_week=?');$q->execute([$doctorId,$day]);if($q->fetch())$errors[]='This doctor already has a schedule for that day.';}
if(!$errors){$q=$pdo->prepare('INSERT INTO doctor_schedules(doctor_id,day_of_week,start_time,end_time,slot_minutes) VALUES(?,?,?,?,?)');$q->execute([$doctorId,$day,$old['start_time'],$old['end_time'],$slot]);flash('success','Doctor schedule added.');redirect('/pages/admin/schedules/index.php');}}
$pageTitle='Add schedule';require __DIR__.'/../../../includes/header.php'; ?>
<div class="card form-card"><h1>Add schedule</h1><?php foreach($errors as $err):?><div class="alert alert-error"><?=e($err)?></div><?php endforeach;?>
<form method="post"><?=csrf_field()?>
<label>Doctor<select name="doctor_id" required><option value="">Choose doctor</option><?php foreach($doctors as $d):?><option value="<?=(int)$d['id']?>" <?=$old['doctor_id']==$d['id']?'selected':''?>><?=e($d['full_name'])?></option><?php endforeach;?></select></label>
<label>Day<select name="day_of_week" required><option value="">Choose day</option><?php foreach($days as $n=>$dayName):?><option value="<?=$n?>" <?=$old['day_of_week']==$n?'selected':''?>><?=e($dayName)?></option><?php endforeach;?></select></label>
<div class="grid2"><label>Start time<input type="time" name="start_time" value="<?=e($old['start_time'])?>" required></label><label>End time<input type="time" name="end_time" value="<?=e($old['end_time'])?>" required></label></div>
<label>Appointment slot length<select name="slot_minutes"><?php foreach([10,15,20,30,45,60] as $n):?><option value="<?=$n?>" <?=$old['slot_minutes']==$n?'selected':''?>><?=$n?> minutes</option><?php endforeach;?></select></label>
<button class="btn btn-primary">Save schedule</button> <a class="btn btn-light" href="index.php">Cancel</a></form></div><?php require __DIR__.'/../../../includes/footer.php'; ?>
