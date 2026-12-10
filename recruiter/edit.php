<?php
require_once __DIR__.'/../includes/functions.php';
require_role('recruiter');
$id=(int)($_GET['id']??0);
$s=db()->prepare('SELECT * FROM internships WHERE id=? AND recruiter_id=?');
$s->execute([$id,user()['id']]);
$j=$s->fetch();
if(!$j){http_response_code(404);exit('Internship not found');}
if($_SERVER['REQUEST_METHOD']==='POST'){
    check_csrf();
    db()->prepare("UPDATE internships SET title=?,company=?,location=?,type=?,description=?,status='pending' WHERE id=? AND recruiter_id=?")
      ->execute([trim($_POST['title']),trim($_POST['company']),trim($_POST['location']),trim($_POST['type']),trim($_POST['description']),$id,user()['id']]);
    flash('Changes saved. This internship has been sent to admin for approval again.');
    go('/a/recruiter/index.php');
}
include __DIR__.'/../includes/header.php';
?>
<div class="page-heading"><div><span class="eyebrow">RECRUITER WORKSPACE</span><h1>Edit internship</h1><p>After editing, the listing returns to admin review.</p></div></div>
<form class="formbox" method="post">
<input type="hidden" name="csrf" value="<?=csrf()?>">
<label>Title</label><input name="title" value="<?=e($j['title'])?>" required>
<label>Company</label><input name="company" value="<?=e($j['company'])?>" required>
<label>Location</label><input name="location" value="<?=e($j['location'])?>" required>
<label>Type</label><input name="type" value="<?=e($j['type'])?>" required>
<label>Description</label><textarea name="description" required><?=e($j['description'])?></textarea>
<button class="button">Save and resubmit for approval</button>
</form>
<?php include __DIR__.'/../includes/footer.php'; ?>
