<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #F8F9FC;
    }

    .form-container-simple {
        max-width: 700px;
        margin: 3rem auto;
        animation: fadeIn 0.7s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .card-simple {
        background-color: #ffffff;
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        padding: 2.5rem 3rem;
    }

    .form-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    .form-header .icon {
        font-size: 2.5rem;
        color: #f39c12; /* Warna kuning untuk edit */
        margin-bottom: 1rem;
    }
    .form-header .title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
    }
    .form-header .subtitle {
        font-size: 1rem;
        color: #7f8c8d;
    }

    .form-floating .form-control, .form-select {
        height: calc(3.5rem + 2px);
        line-height: 1.25;
        border-radius: 12px;
        border: 1px solid #dee2e6;
    }
    .form-floating .form-control:focus, .form-select:focus {
        border-color: #f39c12;
        box-shadow: 0 0 0 4px rgba(243, 156, 18, 0.15);
    }
    .form-floating > label {
        padding: 1rem 1.25rem;
    }
    
    .btn-save-primary {
        background: linear-gradient(45deg, #f39c12, #e67e22);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.9rem 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
        transition: all 0.3s ease;
    }
    .btn-save-primary:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(243, 156, 18, 0.4);
    }
    .cancel-link {
        color: #7f8c8d;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s;
    }
    .cancel-link:hover {
        color: #2c3e50;
    }
</style>
<!-- Akhir: Custom CSS -->

<div class="form-container-simple">
    <div class="card card-simple">
        <div class="form-header">
            <i class="fas fa-user-edit icon"></i>
            <h3 class="title">Edit Pengguna</h3>
            <p class="subtitle">Perbarui data lengkap pengguna di bawah ini.</p>
        </div>

        <form action="/admin/users/update/<?= $user['id']; ?>" method="post">
            <?= csrf_field(); ?>
            
            <h5 class="mb-3 mt-4">Informasi Akun</h5>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" value="<?= old('nama_lengkap', $user['nama_lengkap']); ?>" required>
                <label for="nama_lengkap">Nama Lengkap</label>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" value="<?= old('username', $user['username']); ?>" required>
                        <label for="username">Username</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password Baru">
                        <label for="password">Password Baru</label>
                    </div>
                </div>
            </div>
             <div class="form-floating mb-3">
                <select class="form-select" id="role" name="role">
                    <option value="user" <?= ($user['role'] == 'user') ? 'selected' : ''; ?>>User (Mahasiswa)</option>
                    <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                </select>
                <label for="role">Role</label>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Informasi Akademik</h5>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="npm" name="npm" placeholder="NPM" value="<?= old('npm', $user['npm']); ?>">
                <label for="npm">NPM (Nomor Pokok Mahasiswa)</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="program_studi" name="program_studi" placeholder="Program Studi" value="<?= old('program_studi', $user['program_studi']); ?>">
                <label for="program_studi">Program Studi</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Jurusan" value="<?= old('jurusan', $user['jurusan']); ?>">
                <label for="jurusan">Jurusan</label>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-5">
                <a href="/admin/users" class="cancel-link">Batal</a>
                <button type="submit" class="btn btn-save-primary">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>

