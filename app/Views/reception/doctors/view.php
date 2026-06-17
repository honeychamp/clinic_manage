<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h5>Doctor: <?= esc($doctor['name']) ?> (<?= esc($doctor['specialization']) ?>)</h5>
<p>Phone: <?= esc($doctor['phone']) ?> | Today: <?= esc($today) ?></p>
<h6>Today’s Queue</h6>
<table class="table table-sm">
  <thead><tr><th>Token</th><th>Patient</th><th>Status</th><th>Fee</th></tr></thead>
  <tbody>
    <?php foreach ($queue as $q): ?>
      <tr>
        <td>#<?= esc($q['token_no']) ?></td>
        <td><?= esc($q['patient_name']) ?></td>
        <td><span class="badge bg-secondary"><?= esc($q['status']) ?></span></td>
        <td>Rs <?= number_format($q['doctor_fee'],2) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?= $this->endSection() ?>
