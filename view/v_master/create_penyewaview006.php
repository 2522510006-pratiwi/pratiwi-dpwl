<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Entri Data Penyewa</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('Penyewa_C006/index') ?>">Master Penyewa</a></li>
                        <li class="breadcrumb-item active">Entri Penyewa</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-plus"></i> Form Entri Data Penyewa
                    </h3>
                </div>

                <form action="<?= base_url('Penyewa_C006/simpan') ?>" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="user_plg006">Username (User Pelanggan)</label>
                                    <input type="text" class="form-control" id="user_plg006" name="user_plg006" placeholder="Contoh: Budi123" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Sandi006">Kata Sandi (Password)</label>
                                    <input type="password" class="form-control" id="Sandi006" name="Sandi006" placeholder="Masukkan kata sandi" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="Nik006">NIK</label>
                                    <input type="text" class="form-control" id="Nik006" name="Nik006" placeholder="Nomor Induk Kependudukan" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nm_lngkp006">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nm_lngkp006" name="nm_lngkp006" placeholder="Contoh: Budi Santoso" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="no_hp006">No. Handphone</label>
                                    <input type="text" class="form-control" id="no_hp006" name="no_hp006" placeholder="Contoh: 081234567890" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="almt_lngkp006">Alamat Lengkap</label>
                            <textarea class="form-control" id="almt_lngkp006" name="almt_lngkp006" rows="3" placeholder="Masukkan alamat lengkap penyewa" required></textarea>
                        </div>

                        <hr>
                        <h5><i class="fas fa-id-card"></i> Dokumen Identitas</h5>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ft_ktp">Foto KTP (ft_ktp)</label>
                                    <input type="file" class="form-control" id="ft_ktp" name="ft_ktp" accept=".jpg,.jpeg,.png" required>
                                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ft_sim_a">Foto SIM A (ft_sim_a)</label>
                                    <input type="file" class="form-control" id="ft_sim_a" name="ft_sim_a" accept=".jpg,.jpeg,.png" required>
                                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('Penyewa_C006/index') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>