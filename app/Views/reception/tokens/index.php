<?= $this->extend('layouts/blank') ?>
<?= $this->section('content') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Today's Queue</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #1e293b 0%, #0f172a 100%);
        }
        .topbar {
            background: linear-gradient(90deg, #0ea5e9 0%, #1e293b 100%);
            padding: 18px 24px;
            color: #fff;
            border-bottom-left-radius: 24px;
            box-shadow: 0 2px 12px rgba(30,41,59,0.10);
        }

        .page-header {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            color: white;
            padding: 16px 22px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.15);
        }

        .card {
            border-radius: 14px !important;
            overflow: hidden;
            box-shadow: 0px 6px 18px rgba(0,0,0,0.10);
        }

        .table thead {
            background: #0d6efd;
            color: white;
        }

        .btn-primary {
            background-color: #0d6efd;
        }
        .btn-success {
            border-radius: 8px;
        }
        .btn-danger {
            border-radius: 8px;
        }

        .badge {
            font-size: 0.85rem;
            padding: 6px 10px;
        }
    </style>

</head>
<body>

<!-- Topbar -->
<div class="topbar d-flex justify-content-between align-items-center">
    <h4 class="m-0">Receptionist Dashboard</h4>
    <a href="/reception/logout" class="btn btn-light btn-sm">Logout</a>
</div>

<div class="container py-4">

    <!-- Page Title -->
    <div class="page-header">
        <h4 class="m-0">Today's Queue (<?= esc($today) ?>)</h4>
    </div>

    <!-- Card -->
    <div class="card">
        <div class="card-body">

            <!-- Top Bar -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Patient Tokens</h5>
                <a href="/reception/tokens/book" class="btn btn-primary btn-sm">
                    ➕ Book Token
                </a>
            </div>

            <!-- Table -->
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Token</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Status</th>
                        <th>Fee</th>
                        <th width="170">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($tokens as $row): ?>
                        <tr>
                            <td><strong>#<?= esc($row['token_no']) ?></strong></td>
                            <td><?= esc($row['patient_name']) ?></td>
                            <td><?= esc($row['doctor_name']) ?></td>

                            <td>
                                <?php
                                    $color = "secondary";
                                    if ($row['status'] == "pending")     $color = "warning";
                                    if ($row['status'] == "in-progress") $color = "info";
                                    if ($row['status'] == "completed")   $color = "success";
                                    if ($row['status'] == "cancelled")   $color = "danger";
                                ?>
                                <span class="badge bg-<?= $color ?>"><?= esc($row['status']) ?></span>
                            </td>

                            <td>Rs <?= number_format($row['doctor_fee'], 2) ?></td>

                            <td>
                                <a href="/reception/tokens/complete/<?= $row['id'] ?>" 
                                   class="btn btn-success btn-sm">
                                    ✔ Complete
                                </a>
                                <a href="/reception/tokens/cancel/<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Cancel token?')">
                                    ✖ Cancel
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?= $this->endSection() ?>
