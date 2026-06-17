<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h5>Doctors</h5>
<table class="table table-striped">
  <thead><tr><th>Name</th><th>Specialization</th><th>Phone</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($doctors as $d): ?>
      <tr>
        <td><?= esc($d['name']) ?></td>
        <td><?= esc($d['specialization']) ?></td>
        <td><?= esc($d['phone']) ?></td>
        <td><a href="/reception/doctors/view/<?= $d['id'] ?>" class="btn btn-sm btn-info">View</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?= $this->endSection() ?>
