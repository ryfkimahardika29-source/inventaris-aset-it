<?php
/**
 * Form aset yang dipakai bersama oleh halaman Tambah dan Edit.
 * Variabel yang dibutuhkan: $data, $errors, $kategoriList, $lokasiList, $labelTombol, $urlBatal
 */
?>
<?php if ($errors): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle"></i> Ada <?= count($errors) ?> isian yang perlu diperbaiki. Periksa kolom yang ditandai merah.
    </div>
<?php endif; ?>

<form method="post">
    <?= csrf_field() ?>

    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="section-label"><i class="bi bi-cpu"></i> Identitas Perangkat</div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="kode_aset">Kode Aset <span class="text-danger">*</span></label>
                    <input type="text" class="form-control mono<?= invalid($errors, 'kode_aset') ?>" id="kode_aset" name="kode_aset"
                           value="<?= e($data['kode_aset']) ?>" maxlength="20" required>
                    <?= error_text($errors, 'kode_aset') ?>
                </div>
                <div class="col-md-8">
                    <label class="form-label" for="nama_perangkat">Nama Perangkat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?= invalid($errors, 'nama_perangkat') ?>" id="nama_perangkat" name="nama_perangkat"
                           value="<?= e($data['nama_perangkat']) ?>" maxlength="100" placeholder="Contoh: Laptop Staf Marketing" required>
                    <?= error_text($errors, 'nama_perangkat') ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="kategori_id">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select<?= invalid($errors, 'kategori_id') ?>" id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih kategori</option>
                        <?php foreach ($kategoriList as $k): ?>
                            <option value="<?= (int) $k['id'] ?>" <?= (int) $k['id'] === (int) $data['kategori_id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_text($errors, 'kategori_id') ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="merek">Merek</label>
                    <input type="text" class="form-control<?= invalid($errors, 'merek') ?>" id="merek" name="merek"
                           value="<?= e($data['merek']) ?>" maxlength="50" placeholder="Contoh: MikroTik">
                    <?= error_text($errors, 'merek') ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="model">Model</label>
                    <input type="text" class="form-control<?= invalid($errors, 'model') ?>" id="model" name="model"
                           value="<?= e($data['model']) ?>" maxlength="50" placeholder="Contoh: RB750Gr3">
                    <?= error_text($errors, 'model') ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="serial_number">Serial Number</label>
                    <input type="text" class="form-control mono<?= invalid($errors, 'serial_number') ?>" id="serial_number" name="serial_number"
                           value="<?= e($data['serial_number']) ?>" maxlength="50">
                    <?= error_text($errors, 'serial_number') ?>
                </div>
            </div>

            <hr class="my-4">
            <div class="section-label"><i class="bi bi-diagram-3"></i> Jaringan</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="ip_address">IP Address</label>
                    <input type="text" class="form-control mono<?= invalid($errors, 'ip_address') ?>" id="ip_address" name="ip_address"
                           value="<?= e($data['ip_address']) ?>" maxlength="45" placeholder="192.168.1.10">
                    <?= error_text($errors, 'ip_address') ?>
                    <div class="form-text">Kosongkan jika perangkat tidak punya IP (misalnya switch unmanaged).</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="mac_address">MAC Address</label>
                    <input type="text" class="form-control mono<?= invalid($errors, 'mac_address') ?>" id="mac_address" name="mac_address"
                           value="<?= e($data['mac_address']) ?>" maxlength="17" placeholder="4C:5E:0C:12:34:56">
                    <?= error_text($errors, 'mac_address') ?>
                </div>
            </div>

            <hr class="my-4">
            <div class="section-label"><i class="bi bi-geo-alt"></i> Lokasi &amp; Kondisi</div>
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label" for="lokasi">Lokasi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?= invalid($errors, 'lokasi') ?>" id="lokasi" name="lokasi" list="daftar-lokasi"
                           value="<?= e($data['lokasi']) ?>" maxlength="100" placeholder="Contoh: Ruang Server" required>
                    <datalist id="daftar-lokasi">
                        <?php foreach ($lokasiList as $lokasi): ?>
                            <option value="<?= e($lokasi) ?>">
                        <?php endforeach; ?>
                    </datalist>
                    <?= error_text($errors, 'lokasi') ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="kondisi">Kondisi <span class="text-danger">*</span></label>
                    <select class="form-select<?= invalid($errors, 'kondisi') ?>" id="kondisi" name="kondisi" required>
                        <?php foreach (KONDISI as $k): ?>
                            <option value="<?= e($k) ?>" <?= $k === $data['kondisi'] ? 'selected' : '' ?>><?= e($k) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_text($errors, 'kondisi') ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="tanggal_pembelian">Tanggal Pembelian</label>
                    <input type="date" class="form-control<?= invalid($errors, 'tanggal_pembelian') ?>" id="tanggal_pembelian" name="tanggal_pembelian"
                           value="<?= e($data['tanggal_pembelian']) ?>" max="<?= date('Y-m-d') ?>">
                    <?= error_text($errors, 'tanggal_pembelian') ?>
                </div>
                <div class="col-12">
                    <label class="form-label" for="keterangan">Keterangan</label>
                    <textarea class="form-control<?= invalid($errors, 'keterangan') ?>" id="keterangan" name="keterangan" rows="3"
                              maxlength="1000" placeholder="Spesifikasi, riwayat perbaikan, catatan konfigurasi, dll."><?= e($data['keterangan']) ?></textarea>
                    <?= error_text($errors, 'keterangan') ?>
                </div>
            </div>
        </div>
        <div class="card-body border-top d-flex justify-content-end gap-2">
            <a href="<?= e($urlBatal) ?>" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($labelTombol) ?></button>
        </div>
    </div>
</form>
