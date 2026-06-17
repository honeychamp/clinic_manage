<?= $this->extend('layouts/blank') ?>
<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Receptionist Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(120deg, #1e293b 0%, #0f172a 100%); min-height: 100vh; }
    .topbar { background: linear-gradient(90deg, #0ea5e9 0%, #1e293b 100%); padding: 18px 24px; color: #fff; border-bottom-left-radius: 24px; box-shadow: 0 2px 12px rgba(30,41,59,0.10); }
    .card-box { border-radius: 14px; box-shadow: 0 3px 16px rgba(14,165,233,0.10); transition: 0.3s ease; background: #fff; border: none; }
    .card-box:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 6px 24px rgba(14,165,233,0.18); }
    .btn-main { background: linear-gradient(90deg, #f59e42 0%, #fbbf24 100%); color: #1e293b; border-radius: 8px; font-weight: 600; border: none; box-shadow: 0 2px 8px rgba(251,191,36,0.10); }
    .btn-main:hover { background: linear-gradient(90deg, #fbbf24 0%, #f59e42 100%); color: #fff; }
    .section-title { font-weight: bold; margin-bottom: 15px; color: #0ea5e9; letter-spacing: 0.5px; }
    .alert-primary { background: linear-gradient(90deg, #0ea5e9 0%, #38bdf8 100%); color: #fff; border: none; font-weight: 500; box-shadow: 0 2px 8px rgba(14,165,233,0.10); }
    .stats-blue { background: linear-gradient(120deg, #0ea5e9 0%, #1e293b 100%); color: #fff; }
    .stats-green { background: linear-gradient(120deg, #10b981 0%, #22d3ee 100%); color: #fff; }
    .stats-gold { background: linear-gradient(120deg, #fbbf24 0%, #f59e42 100%); color: #fff; }
    .stats-red { background: linear-gradient(120deg, #ef4444 0%, #f87171 100%); color: #fff; }
    .table thead { background: #f1f5f9; }
    .badge.bg-success { background: linear-gradient(90deg, #10b981 0%, #22d3ee 100%) !important; color: #fff !important; }
    .badge.bg-warning { background: linear-gradient(90deg, #fbbf24 0%, #f59e42 100%) !important; color: #fff !important; }
    .badge.bg-danger { background: linear-gradient(90deg, #ef4444 0%, #f87171 100%) !important; color: #fff !important; }
  </style>
</head>
<body>
  <div class="topbar d-flex justify-content-between">
    <h4 class="m-0">Receptionist Dashboard</h4>
    <a href="/reception/logout" class="btn btn-light btn-sm">Logout</a>
  </div>

  <div class="container mt-4">
    <div class="alert alert-primary">
      👋 Welcome, Receptionist! <strong>Have a productive day</strong>.
    </div>

    <h5 class="section-title">Quick Actions</h5>
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="card card-box p-4">
          <h5>➕ Add New Patient</h5>
          <p class="text-muted">Register a new patient in the clinic system.</p>
          <a href="/reception/patients/create" class="btn btn-main">Add Patient</a>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card card-box p-4">
          <h5>👥 View Registered Patients</h5>
          <p class="text-muted">See and manage all registered patients.</p>
          <a href="/reception/patients" class="btn btn-main">View Patients</a>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card card-box p-4">
          <h5>🔢 Book Token</h5>
          <p class="text-muted">Assign a queue/token to a patient for their visit.</p>
          <a href="/reception/tokens/book" class="btn btn-main">Book Token</a>
        </div>
      </div>
    </div>

    <h5 class="section-title mt-4">Today’s Overview</h5>
    <div class="row">
      <div class="col-md-3 mb-3"><div class="card card-box p-4 text-center stats-blue"><h6>Total Patients</h6><h3><?= $stats['totalPatients'] ?></h3></div></div>
      <div class="col-md-3 mb-3"><div class="card card-box p-4 text-center stats-green"><h6>New Patient</h6><h3><?= $stats['newPatients'] ?></h3></div></div>
      <div class="col-md-3 mb-3"><div class="card card-box p-4 text-center stats-gold"><h6>Waiting Patients</h6><h3><?= $stats['waitingPatients'] ?></h3></div></div>
      <div class="col-md-3 mb-3"><div class="card card-box p-4 text-center stats-red"><h6>Completed Tokens</h6><h3><?= $stats['completedTokens'] ?></h3></div></div>
    </div>

    <h5 class="section-title mt-4">Recent Appointments</h5>
    <div class="card card-box p-3">
      <table class="table table-hover">
        <thead class="table-light">
          <tr><th>Patient</th><th>Doctor</th><th>Token</th><th>Status</th></tr>
        </thead>
        <tbody>
          <!-- Example static; wire dynamically if needed -->
          <tr><td>Ali Raza</td><td>Dr. Ahmed</td><td>#1</td><td><span class="badge bg-success">Confirmed</span></td></tr>
          <tr><td>Sara Khan</td><td>Dr. Sarah</td><td>#2</td><td><span class="badge bg-warning">Pending</span></td></tr>
          <tr><td>Bilal</td><td>Dr. Ali</td><td>#3</td><td><span class="badge bg-danger">Cancelled</span></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
<?= $this->endSection() ?>
