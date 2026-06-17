<?= $this->extend('layouts/blank') ?>
<?= $this->section('content') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Patient</title>

    <!-- Bootstrap CDN (latest) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Page Background Color (Change anytime) */
        body {
            background: linear-gradient(120deg, #1e293b 0%, #0f172a 100%) !important;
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
            border: none;
            border-radius: 14px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.10);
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
            letter-spacing: .5px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .form-control,
        .form-select {
            height: 48px;
            border-radius: 10px;
            border: 1px solid #bcd0ff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0066cc;
            box-shadow: 0 0 5px rgba(0, 102, 204, 0.3);
        }

        .btn-primary {
            background: #0066cc;
            border: none;
            padding: 12px 28px;
            font-size: 16px;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background: #004c99;
        }

        .btn-secondary {
            border-radius: 10px;
            padding: 12px 28px;
        }
    </style>
</head>

<body>

<!-- Topbar -->
<div class="topbar d-flex justify-content-between align-items-center">
    <h4 class="m-0">Receptionist Dashboard</h4>
    <a href="/reception/logout" class="btn btn-light btn-sm">Logout</a>
</div>

<!-- Content -->
<div class="container mt-4">

    <div class="clinic-card">

        <!-- Header -->
        <div class="clinic-header">
            <h4>➕ Add New Patient</h4>
            <small style="opacity: .9;">Fill all required details to register a new patient</small>
        </div>

        <!-- Body -->
        <div class="card-body p-4">

            <form method="post">
                <?= csrf_field() ?>

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter patient full name" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option disabled selected>Select gender...</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="03123456789">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" placeholder="Enter complete address">
                    </div>

                </div>

                <div class="mt-4 d-flex justify-content-end gap-3">
                    <button class="btn btn-primary">
                        💾 Save Patient
                    </button>
                    <a href="/reception/patients" class="btn btn-secondary">
                        ❌ Cancel
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>

<?= $this->endSection() ?>
