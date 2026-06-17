<?= $this->extend('layouts/blank') ?>
<?= $this->section('content') ?>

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
</style>

<div class="topbar d-flex justify-content-between">
    <h4 class="m-0">Receptionist Dashboard</h4>
    <a href="/reception/logout" class="btn btn-light btn-sm">Logout</a>
</div>

<div class="container mt-4">

    <div class="clinic-card">

        <div class="clinic-header">
            <h4>👤 Patient Profile</h4>
            <small style="opacity:.8;">Basic information and visit history</small>
        </div>

        <div class="card-body p-4">
            <h5 class="mb-3"><?= esc($patient['name']) ?></h5>

            <div class="profile-line"><strong>Phone:</strong> <?= esc($patient['phone']) ?></div>
            <div class="profile-line"><strong>Gender:</strong> <?= esc($patient['gender']) ?></div>
            <div class="profile-line"><strong>Date of Birth:</strong> <?= esc($patient['dob'] ?? 'N/A') ?></div>
            <div class="profile-line"><strong>Address:</strong> <?= esc($patient['address']) ?></div>
        </div>

    </div>

    <h5 class="mt-4 mb-3">Book Token</h5>

    <div class="card shadow-lg p-4">

        <form method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label"><strong>Patient Name</strong></label>
                <input type="text" class="form-control" value="<?= esc($patient['name']) ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Select Doctor</strong></label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach($doctors as $d): ?>
                        <option value="<?= $d['id'] ?>">
                            <?= esc($d['name']) ?> — <?= esc($d['specialization']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Visit Date</strong></label>
                <input type="date" name="visit_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Doctor Fee</strong></label>
                <input type="text" class="form-control" value="300" readonly>
            </div>

            <button class="btn btn-primary w-100">Book Token</button>
        </form>

    </div>

</div>

<?= $this->endSection() ?>
