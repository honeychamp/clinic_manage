<?= $this->extend('layouts/blank') ?>
<?= $this->section('content') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Patients</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #1e293b 0%, #0f172a 100%);
            font-family: "Poppins", sans-serif;
        }

        
        .topbar {
            background: linear-gradient(90deg, #0ea5e9 0%, #1e293b 100%);
            padding: 18px 24px;
            color: #fff;
            border-bottom-left-radius: 24px;
            box-shadow: 0 2px 12px rgba(30,41,59,0.10);
        }

        .page-title {
            color: #fff;
            font-weight: 600;
        }

        .card-custom {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 25px rgba(0,0,0,0.20);
        }

        .card-header-custom {
            background: linear-gradient(90deg, #0ea5e9 0%, #0369a1 100%);
            color: #fff;
            padding: 18px 20px;
            font-size: 18px;
            font-weight: 600;
        }

        .btn-primary {
            background: #0ea5e9;
            border: none;
        }
        .btn-primary:hover {
            background: #0369a1;
        }

        .table thead {
            background: #1e293b;
            color: #fff;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background: #f1f5f9;
        }
    </style>
</head>

<body>

<!-- Topbar -->
<div class="topbar d-flex justify-content-between align-items-center">
    <h4 class="m-0">Receptionist Dashboard</h4>
    <a href="/reception/logout" class="btn btn-light btn-sm">Logout</a>
</div>


<div class="container py-5">

    <!-- PAGE TITLE + BUTTON -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">🧑‍⚕️ Registered Patients</h2>
        <a href="/reception/patients/create" class="btn btn-primary btn-lg">+ Add Patient</a>
    </div>

    <!-- CARD START -->
    <div class="card card-custom">

        <div class="card-header card-header-custom">
            Patient List
        </div>

        <div class="card-body bg-white">

            <table class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Address</th>
                        
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($patients as $p): ?>
                    <tr>
                        <td><?= esc($p['name']) ?></td>
                        <td><?= !empty($p['dob']) ? esc($p['dob']) : '-' ?></td>
                        <td><?= esc($p['gender']) ?></td>
                        <td><?= esc($p['phone']) ?></td>
                        <td><?= esc($p['address']) ?></td>

                        <td>
                            <a href="/reception/patients/view/<?= $p['id'] ?>" class="btn btn-sm btn-info">View</a>
                            <a href="/reception/patients/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="/reception/patients/delete/<?= $p['id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete patient?')">Delete</a>
                        </td>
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
