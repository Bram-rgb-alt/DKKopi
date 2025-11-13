<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Manajemen Users</h3>
<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['username'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><span class="badge bg-<?= $u['role']=='admin'?'danger':'secondary' ?>"><?= $u['role'] ?></span></td>
            <td>
                <a href="/admin/users/delete/<?= $u['id'] ?>" class="btn btn-sm btn-danger"
                    onclick="return confirm('Hapus user ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>