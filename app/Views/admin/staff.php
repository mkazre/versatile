<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="two-col">
  <div class="panel">
    <div class="panel-h"><h3>Team</h3><span class="small muted">Managers can do everything except settings, staff, imports &amp; activity log</span></div>
    <table class="table">
      <thead><tr><th>Name</th><th>Role</th><th>Last login</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($staff as $s): ?>
        <tr><td><strong><?= esc($s['first_name'] . ' ' . $s['last_name']) ?></strong><div class="xs muted"><?= esc($s['email']) ?></div></td>
        <td colspan="3">
          <form method="post" action="<?= site_url('admin/staff') ?>" class="flex flex-wrap" style="gap:8px">
            <?= csrf_field() ?><input type="hidden" name="user_id" value="<?= $s['id'] ?>">
            <select class="select input-sm" name="role" style="width:auto" <?= (int) $s['id'] === \App\Libraries\Auth::id() ? 'disabled' : '' ?>><?php foreach (['admin' => 'Admin', 'manager' => 'Manager', 'customer' => 'Remove staff access'] as $k => $l): ?><option value="<?= $k ?>" <?= $s['role'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
            <label class="check mb-0 small"><input type="checkbox" name="is_active" value="1" <?= $s['is_active'] ? 'checked' : '' ?>> Active</label>
            <span class="small muted"><?= time_ago($s['last_login_at']) ?></span>
            <?php if ((int) $s['id'] !== \App\Libraries\Auth::id()): ?><button class="btn btn-soft btn-xs" type="submit">Update</button><?php else: ?><span class="badge badge-blue">You</span><?php endif ?>
          </form>
        </td></tr>
      <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <form class="panel" method="post" action="<?= site_url('admin/staff') ?>">
    <?= csrf_field() ?>
    <div class="panel-h"><h3>Add staff member</h3></div>
    <div class="panel-b">
      <div class="form-row"><div class="field"><label>First name</label><input class="input" name="first_name" value="<?= esc(old('first_name'), 'attr') ?>" required></div><div class="field"><label>Last name</label><input class="input" name="last_name" value="<?= esc(old('last_name'), 'attr') ?>"></div></div>
      <div class="field"><label>Email</label><input class="input" type="email" name="email" value="<?= esc(old('email'), 'attr') ?>" required></div>
      <div class="field"><label>Role</label><select class="select" name="role"><option value="manager">Manager</option><option value="admin">Admin</option></select></div>
      <div class="field"><label>Temporary password</label><input class="input" type="text" name="password" minlength="10" required autocomplete="off"><span class="hint">Min 10 characters. Ask them to change it after first login.</span></div>
      <button class="btn btn-primary" type="submit">Create account</button>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
