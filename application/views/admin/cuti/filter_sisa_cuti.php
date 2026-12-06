<form action="<?= base_url('admin/cuti/sisa_cuti'); ?>" method="get" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
        <label for="filter-tahun-cuti" class="form-label">Tahun Cuti</label>
        <select name="tahun" id="filter-tahun-cuti" class="form-select">
            <?php if ($tahun < 2025 || $tahun > (int) date('Y') + 1) : ?>
                <option value="<?= $tahun; ?>" selected><?= $tahun; ?></option>
            <?php endif; ?>
            <?php for ($th = 2025; $th <= (int) date('Y') + 1; $th++) : ?>
                <option value="<?= $th; ?>" <?= $tahun === $th ? 'selected' : ''; ?>><?= $th; ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-auto">
        <label for="filter-jenis-cuti" class="form-label">Jenis Cuti</label>
        <select name="jenis_cuti" id="filter-jenis-cuti" class="form-select">
            <option value="tahunan" <?= $jenisCuti === 'tahunan' ? 'selected' : ''; ?>>Cuti Tahunan</option>
            <option value="bersama" <?= $jenisCuti === 'bersama' ? 'selected' : ''; ?>>Cuti Bersama</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Tampilkan</button>
    </div>
</form>
