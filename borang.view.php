<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Permohonan Bangun Awal Di Hari Cuti</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="index.php?sumber=session" class="btn btn-outline-primary">Session</a>
        <a href="index.php?sumber=cookies" class="btn btn-outline-primary">Cookies</a>
        <a href="index.php?sumber=mysql" class="btn btn-outline-primary">MySQL</a>
    </div>
    <h3 class="mb-4">Permohonan Bangun Awal Di Hari Cuti</h3>
        <form action="proses.php" method="post" novalidate>
        <div class="mb-3">
            <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama'] ?? '') ?>">
            <div class="text-danger"><?= $ralat['nama'] ?? '' ?></div>
        </div>
        <div class="mb-3">
            <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
            <input type="text" name="no_kp" class="form-control" value="<?= htmlspecialchars($data['no_kp'] ?? '') ?>">
            <div class="text-danger"><?= $ralat['no_kp'] ?? '' ?></div>
        </div>
        <div class="mb-3">
            <label class="form-label">E-mel <span class="text-danger">*</span></label>
            <input type="email" name="emel" class="form-control" value="<?= htmlspecialchars($data['emel'] ?? '') ?>">
            <div class="text-danger"><?= $ralat['emel'] ?? '' ?></div>
        </div>
        <div class="mb-3">
            <label class="form-label">Tarikh Cuti <span class="text-danger">*</span></label>
            <input type="date" name="tarikh" class="form-control" value="<?= htmlspecialchars($data['tarikh'] ?? '') ?>">
            <div class="text-danger"><?= $ralat['tarikh'] ?? '' ?></div>
        </div>
        <div class="mb-3">
            <label class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
            <textarea name="sebab" class="form-control" rows="3"><?= htmlspecialchars($data['sebab'] ?? '') ?></textarea>
            <div class="text-danger"><?= $ralat['sebab'] ?? '' ?></div>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
    </form>
</div>
</body>
</html>