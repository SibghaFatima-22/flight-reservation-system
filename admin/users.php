<?php
require_once '../config/db.php';
requireRole('admin');
$pageTitle = 'Users';
$action=$_GET['action']??'list';
$editId=(int)($_GET['id']??0);
$success=$error='';

// Delete
if($action==='delete' && $editId) {
    if($editId===$_SESSION['user_id']) { $error="You can't delete your own account."; $action='list'; }
    else { $conn->query("DELETE FROM users WHERE id=$editId"); $success='User deleted.'; $action='list'; }
}

// Save
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_user'])) {
    $id=(int)($_POST['user_id']??0);
    $name=$conn->real_escape_string(trim($_POST['name']??''));
    $email=$conn->real_escape_string(trim($_POST['email']??''));
    $role=$conn->real_escape_string($_POST['role']??'passenger');
    $phone=$conn->real_escape_string(trim($_POST['phone']??''));
    $pwd=trim($_POST['password']??'');
    if(empty($name)||empty($email)) { $error='Name and email are required.'; $action=$id?'edit':'add'; }
    else {
        if($id) {
            $pwdSql = $pwd ? ",password='".password_hash($pwd,PASSWORD_BCRYPT)."'" : '';
            $conn->query("UPDATE users SET name='$name',email='$email',role='$role',phone='$phone'$pwdSql WHERE id=$id");
            $success='User updated!';
        } else {
            if(empty($pwd)) { $error='Password is required for new users.'; $action='add'; }
            else {
                $hash=password_hash($pwd,PASSWORD_BCRYPT);
                $conn->query("INSERT INTO users (name,email,password,role,phone) VALUES ('$name','$email','$hash','$role','$phone')");
                $success='User added!';
            }
        }
        if(!$error) $action='list';
    }
}

$editUser=null;
if($action==='edit'&&$editId) { $editUser=$conn->query("SELECT * FROM users WHERE id=$editId")->fetch_assoc(); if(!$editUser) $action='list'; }

$roleFilter=$conn->real_escape_string($_GET['role']??'');
$search=$conn->real_escape_string($_GET['search']??'');
$where="WHERE 1=1";
if($roleFilter) $where.=" AND role='$roleFilter'";
if($search)     $where.=" AND (name LIKE '%$search%' OR email LIKE '%$search%')";
$users=$conn->query("SELECT u.*,(SELECT COUNT(*) FROM bookings WHERE user_id=u.id) as bcount FROM users u $where ORDER BY u.created_at DESC")->fetch_all(MYSQLI_ASSOC);
include '_head.php';
?>

<div class="pg-header">
    <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <h1><i class="bi bi-people me-2"></i><?=$action==='list'?'Manage Users':($action==='add'?'Add User':'Edit User')?></h1>
            <p><?=$action==='list'?count($users).' users in the system':'Fill in user details'?></p>
        </div>
        <?php if($action==='list'): ?>
        <a href="?action=add" class="btn-primary2"><i class="bi bi-person-plus"></i> Add User</a>
        <?php else: ?>
        <a href="users.php" class="btn-secondary2"><i class="bi bi-arrow-left"></i> Back</a>
        <?php endif; ?>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?=$success?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if($error):   ?><div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i><?=$error?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<?php if($action==='list'): ?>
<!-- Filter tabs -->
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem">
    <?php foreach([''=> 'All', 'admin'=>'Admins','staff'=>'Staff','passenger'=>'Passengers'] as $r=>$label): ?>
    <a href="users.php<?=$r?'?role='.$r:''?>" style="padding:.4rem 1rem;border-radius:50px;font-size:.82rem;font-weight:600;text-decoration:none;background:<?=$roleFilter===$r?'#0a1628':'#fff'?>;color:<?=$roleFilter===$r?'#fff':'#64748b'?>;border:1.5px solid <?=$roleFilter===$r?'#0a1628':'#e2e8f0'?>"><?=$label?></a>
    <?php endforeach; ?>
</div>

<div class="search-bar">
    <i class="bi bi-search" style="color:#94a3b8"></i>
    <form method="GET" style="display:flex;gap:.6rem;flex:1;margin:0">
        <?php if($roleFilter): ?><input type="hidden" name="role" value="<?=htmlspecialchars($roleFilter)?>"> <?php endif; ?>
        <input type="text" name="search" placeholder="Search by name or email..." value="<?=htmlspecialchars($search)?>">
        <button type="submit" class="btn-primary2" style="padding:.55rem 1.1rem"><i class="bi bi-search"></i></button>
        <?php if($search): ?><a href="users.php<?=$roleFilter?'?role='.$roleFilter:''?>" class="btn-secondary2">Clear</a><?php endif; ?>
    </form>
</div>

<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-people me-2"></i>Users</h5>
        <span style="color:rgba(255,255,255,.5);font-size:.8rem"><?=count($users)?> records</span>
    </div>
    <div style="overflow-x:auto">
        <table class="tbl">
            <thead><tr><th>#</th><th>User</th><th>Email</th><th>Phone</th><th>Role</th><th>Bookings</th><th>Joined</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if(empty($users)): ?>
                <tr><td colspan="8"><div class="empty-state"><i class="bi bi-people"></i>No users found</div></td></tr>
            <?php else: ?>
            <?php foreach($users as $i=>$u): ?>
            <tr>
                <td style="color:#94a3b8;font-size:.8rem"><?=$i+1?></td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px">
                        <div style="width:34px;height:34px;border-radius:50%;background:#e8f1ff;color:#1e6fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0">
                            <?=strtoupper(substr($u['name'],0,1))?>
                        </div>
                        <div style="font-weight:600"><?=htmlspecialchars($u['name'])?></div>
                    </div>
                </td>
                <td style="font-size:.85rem;color:#64748b"><?=htmlspecialchars($u['email'])?></td>
                <td style="font-size:.83rem"><?=htmlspecialchars($u['phone']??'—')?></td>
                <td><span class="badge2 b-<?=$u['role']?>"><?=ucfirst($u['role'])?></span></td>
                <td style="font-weight:700;text-align:center"><?=$u['bcount']?></td>
                <td style="font-size:.8rem;color:#94a3b8"><?=date('d M Y',strtotime($u['created_at']))?></td>
                <td>
                    <div style="display:flex;gap:4px">
                        <a href="?action=edit&id=<?=$u['id']?>" class="btn-icon btn-edit" title="Edit"><i class="bi bi-pencil"></i></a>
                        <?php if($u['id']!==$_SESSION['user_id']): ?>
                        <a href="?action=delete&id=<?=$u['id']?>" class="btn-icon btn-del" title="Delete"
                           data-confirm="Delete user <?=htmlspecialchars($u['name'])?>?"><i class="bi bi-trash"></i></a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php else: // ADD/EDIT FORM ?>
<div class="card2">
    <div class="card2-head">
        <h5><i class="bi bi-person me-2"></i><?=$action==='edit'?'Edit: '.htmlspecialchars($editUser['name']??''):'New User'?></h5>
    </div>
    <div class="card2-body">
        <form method="POST">
            <input type="hidden" name="save_user" value="1">
            <?php if($action==='edit'): ?><input type="hidden" name="user_id" value="<?=$editId?>"> <?php endif; ?>
            <?php $u=$editUser??[]; ?>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label2">Full Name *</label>
                    <input type="text" name="name" class="form-control2" value="<?=htmlspecialchars($u['name']??'')?>" required></div>
                <div class="col-md-6"><label class="form-label2">Email *</label>
                    <input type="email" name="email" class="form-control2" value="<?=htmlspecialchars($u['email']??'')?>" required></div>
                <div class="col-md-4"><label class="form-label2">Phone</label>
                    <input type="text" name="phone" class="form-control2" value="<?=htmlspecialchars($u['phone']??'')?>"></div>
                <div class="col-md-4"><label class="form-label2">Role</label>
                    <select name="role" class="form-select2">
                        <?php foreach(['passenger','staff','admin'] as $r): ?>
                        <option value="<?=$r?>" <?=($u['role']??'passenger')===$r?'selected':''?>><?=ucfirst($r)?></option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="col-md-4"><label class="form-label2">Password <?=$action==='edit'?'(leave blank to keep)':'*'?></label>
                    <input type="password" name="password" class="form-control2" placeholder="<?=$action==='edit'?'Leave blank to keep current':''?>"></div>
            </div>
            <div style="display:flex;gap:.75rem;margin-top:1.5rem">
                <button type="submit" class="btn-primary2"><i class="bi bi-check-lg"></i> <?=$action==='edit'?'Update User':'Add User'?></button>
                <a href="users.php" class="btn-secondary2">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?php include '_foot.php'; ?>
