<?= $this->extend('layouts/blank') ?>
<?= $this->section('content') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #1e293b 0%, #0f172a 100%) !important;
            font-family: "Poppins", sans-serif;
        }

        .topbar {
            background: linear-gradient(90deg, #0ea5e9 0%, #1e293b 100%);
            padding: 18px 24px;
            color: #fff;
            border-bottom-left-radius: 24px;
            box-shadow: 0 2px 12px rgba(30,41,59,0.10);
        }

        .clinic-card {
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .clinic-header {
            background: #0066cc;
            color: white;
            padding: 20px 25px;
            border-bottom: 3px solid #004c99;
        }

        .clinic-header h4 {
            margin: 0;
            font-weight: 700;
        }

        .profile-line {
            font-size: 15px;
            padding: 4px 0;
        }

        .table thead {
            background: #0066cc;
            color: white;
        }

        .badge {
            font-size: 12px;
            padding: 6px 10px;
        }
    </style>
</head>

<body>

<div class="topbar d-flex justify-content-between">
    <h4 class="m-0">Receptionist Dashboard</h4>
    <a href="/reception/logout" class="btn btn-light btn-sm">Logout</a>
</div>

<div class="container mt-4">

    <div class="clinic-card">

        <!-- Header -->
        <div class="clinic-header">
            <h4>👤 Patient Profile</h4>
            <small style="opacity:.8;">Basic information and visit history</small>
        </div>

        <!-- Profile Section -->
        <div class="card-body p-4">
            <h5 class="mb-3"><?= esc($patient['name']) ?></h5>

            <div class="profile-line"><strong>Phone:</strong> <?= esc($patient['phone']) ?></div>
            <div class="profile-line"><strong>Gender:</strong> <?= esc($patient['gender']) ?></div>
            <div class="profile-line"><strong>Date of Birth:</strong> <?= esc($patient['dob'] ?? 'N/A') ?></div>

            <div class="profile-line"><strong>Address:</strong> <?= esc($patient['address']) ?></div>

            <div class="profile-line"><strong>Doctor Name:</strong> <?= esc($patient['doctor_name'] ?? 'N/A') ?></div>
        </div>

    </div>

    <!-- Visit History -->
    <div class="clinic-card mt-4">

        <div class="clinic-header">
            <h4>📅 Visit History (Tokens)</h4>
        </div>

        <div class="card-body p-4">
            <table class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Doctor</th>
                        <th>Token</th>
                        <th>Status</th>
                        <th>Fee</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tokens as $t): ?>
                    <tr>
                        <td><?= esc($t['visit_date']) ?></td>
                        
                        <!-- Show doctor name instead of doctor_id -->
                        <td><?= esc($t['doctor_name'] ?? 'N/A') ?></td>

                        <td>#<?= esc($t['token_no']) ?></td>
                        <td>
                            <span class="badge bg-secondary"><?= esc($t['status']) ?></span>
                        </td>
                        <td>Rs <?= number_format($t['doctor_fee'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>

<?= $this->endSection() ?>
