<?php require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$users = db()->query('SELECT id,name,email,role,created_at FROM users ORDER BY id DESC')->fetchAll();
$jobs = db()->query('SELECT i.*,u.name recruiter FROM internships i JOIN users u ON u.id=i.recruiter_id ORDER BY CASE i.status WHEN "pending" THEN 0 ELSE 1 END,i.created_at DESC')->fetchAll();
$counts = db()->query("SELECT COUNT(*) total,SUM(status='pending') pending,SUM(status='approved') approved FROM internships")->fetch();
include __DIR__ . '/../includes/header.php'; ?>
<div class="page-heading">
    <div><span class="eyebrow">ADMINISTRATION</span>
        <h1>Admin dashboard</h1>
        <p>Review internship submissions and manage the platform.</p>
    </div>
</div>
<div class="stats-grid">
    <div class="stat-card"><span>Total internships</span><strong><?= (int) $counts['total'] ?></strong></div>
    <div class="stat-card"><span>Awaiting approval</span><strong><?= (int) $counts['pending'] ?></strong></div>
    <div class="stat-card"><span>Published</span><strong><?= (int) $counts['approved'] ?></strong></div>
    <div class="stat-card"><span>Registered users</span><strong><?= count($users) ?></strong></div>
</div>
<div class="section-head">
    <div>
        <h2>Internship moderation</h2>
        <p>Approve listings before they appear publicly.</p>
    </div>
</div>
<div class="admin-job-list"><?php foreach ($jobs as $j): ?>
        <article class="admin-job">
            <div class="admin-job-info"><span
                    class="status status-<?= e($j['status']) ?>"><?= e(ucfirst($j['status'])) ?></span>
                <h3><?= e($j['title']) ?></h3>
                <p><?= e($j['company']) ?> · <?= e($j['location']) ?></p><small>Posted by <?= e($j['recruiter']) ?> ·
                    <?= e($j['created_at']) ?></small>
                <p class="description"><?= e(mb_substr($j['description'], 0, 260)) ?></p>
            </div>
            <div class="moderation-actions"><?php if ($j['status'] !== 'approved'): ?>
                    <form method="post" action="/a/admin/actions.php"><input type="hidden" name="csrf"
                            value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $j['id'] ?>"><input type="hidden"
                            name="action" value="approve"><button>Approve</button></form>
                <?php endif; ?>    <?php if ($j['status'] !== 'rejected'): ?>
                    <form method="post" action="/a/admin/actions.php"><input type="hidden" name="csrf"
                            value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $j['id'] ?>"><input type="hidden"
                            name="action" value="reject"><button class="button-warning">Reject</button></form><?php endif; ?>
                <form method="post" action="/a/admin/actions.php"
                    onsubmit="return confirm('Permanently delete this internship and its applications?')"><input
                        type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id"
                        value="<?= $j['id'] ?>"><input type="hidden" name="action" value="delete"><button
                        class="button-danger">Delete</button></form>
            </div>
        </article><?php endforeach; ?><?php if (!$jobs): ?>
        <div class="empty-state">
            <h3>No internships submitted</h3>
        </div><?php endif; ?>
</div>
<div class="section-head">
    <div>
        <h2>Platform users</h2>
        <p><?= count($users) ?> registered account(s)</p>
    </div>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody><?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="tag"><?= e($u['role']) ?></span></td>
                    <td><?= e($u['created_at']) ?></td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
