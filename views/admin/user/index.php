<?php
$messages = [
    "created"       => ["success", "Thêm người dùng thành công."],
    "updated"       => ["success", "Cập nhật người dùng thành công."],
    "deleted"       => ["success", "Xóa người dùng thành công."],
    "delete_failed" => ["danger", "Không thể xóa người dùng."],
    "not_found"     => ["danger", "Người dùng không tồn tại."],
    "load_failed"   => ["danger", "Không thể tải dữ liệu người dùng."],
];
$message = $messages[$_GET["mess"] ?? ""] ?? null;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý người dùng</h2>
    <a href="index.php?page=user&action=create" class="btn btn-primary">Thêm người dùng</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?= $message[0] ?>"><?= $message[1] ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user->id ?></td>
                    <td><?= htmlspecialchars($user->fullname) ?></td>
                    <td><?= htmlspecialchars($user->username) ?></td>
                    <td><?= htmlspecialchars($user->email) ?></td>
                    <td><?= htmlspecialchars($user->role) ?></td>
                    <td><?= $user->status == 1 ? "Hoạt động" : "Bị khóa" ?></td>
                    <td>
                        <a href="index.php?page=user&action=edit&id=<?= $user->id ?>"
                           class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="index.php?page=user&action=delete" class="d-inline"
                              onsubmit="return confirm('Bạn có muốn xóa người dùng này?')">
                            <input type="hidden" name="id" value="<?= $user->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
