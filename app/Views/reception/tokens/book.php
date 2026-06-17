<?= $this->extend('layouts/blank') ?>
<?= $this->section('content') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Token</title>

    <!-- Bootstrap -->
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
        .page-title {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: bold;
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<!-- Topbar -->
<div class="topbar d-flex justify-content-between align-items-center">
    <h4 class="m-0">Receptionist Dashboard</h4>
    <a href="/reception/logout" class="btn btn-light btn-sm">Logout</a>
</div>

<div class="container mt-4 mb-5">

    <div class="page-title">Book a Token</div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="post">
                
                <!-- ROW 1 -->
                <div class="row g-3">
                    <!-- Patient -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Patient</label>
                        <select name="patient_id" class="form-select" required>
                            <option value="">Select patient</option>
                            <?php foreach ($patients as $p): ?>
                                <option value="<?= $p['id'] ?>">
                                    <?= esc($p['name']) ?> — <?= esc($p['phone']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Doctor -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Doctor</label>
                        <select name="doctor_id" class="form-select" required>
                            <option value="">Select doctor</option>
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?= $d['id'] ?>">
                                    <?= esc($d['name']) ?> (<?= esc($d['specialization']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- ROW 2 -->
                <div class="row g-3 mt-1">

                    <!-- Visit Date -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Visit Date</label>
                        <input type="date" name="visit_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <!-- DOB -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Date of Birth (DOB)</label>
                        <input type="date" name="dob" class="form-control">
                    </div>

                    <!-- Address -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Address</label>
                        <input type="text" name="address" class="form-control" placeholder="Enter address">
                    </div>
                </div>

                <!-- BUTTONS -->
                <div class="mt-3">
                    <button class="btn btn-primary px-4">Book</button>
                    <a href="/reception/tokens" class="btn btn-secondary px-4">Back</a>
                </div>

            </form>

            <p class="text-muted mt-3">
                Doctor fee will be <strong>Rs 300</strong> automatically.
            </p>

        </div>
    </div>

</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


<?= $this->endSection() ?>
