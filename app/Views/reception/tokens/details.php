<div class="card shadow-lg p-4 mt-4">

    <h4 class="mb-3">Token Booked Successfully</h4>

    <p><strong>Patient:</strong> <?= esc($patient['name']) ?></p>
    <p><strong>Doctor:</strong> <?= esc($doctor['name']) ?> (<?= esc($doctor['specialization']) ?>)</p>
    <p><strong>Token No:</strong> <?= esc($token['token_no']) ?></p>
    <p><strong>Visit Date:</strong> <?= esc($token['visit_date']) ?></p>
    <p><strong>Token Time:</strong> <?= esc($token['token_time']) ?></p>
    <p><strong>Status:</strong> <span class="badge bg-warning">Pending</span></p>
    <p><strong>Doctor Fee:</strong> Rs <?= esc($token['doctor_fee']) ?></p>

    <a href="/reception/dashboard" class="btn btn-dark mt-3">Back</a>
</div>
