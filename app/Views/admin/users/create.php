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
        color: #4a90e2;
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
        border-color: #4a90e2;
        box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.15);
    }
    .form-floating > label {
        padding: 1rem 1.25rem;
    }
    
    .btn-save-primary {
        background: linear-gradient(45deg, #4a90e2, #50e3c2);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.9rem 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
        transition: all 0.3s ease;
    }
    .btn-save-primary:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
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
            <i class="fas fa-user-plus icon"></i>
            <h3 class="title">Tambah Pengguna Baru</h3>
            <p class="subtitle">Isi data lengkap pengguna di bawah ini.</p>
        </div>

        <form action="/admin/users/store" method="post">
            <?= csrf_field(); ?>
            
            <h5 class="mb-3 mt-4">Informasi Akun</h5>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" required>
                <label for="nama_lengkap">Nama Lengkap</label>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                        <label for="username">Username</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                </div>
            </div>
             <div class="form-floating mb-3">
                <select class="form-select" id="role" name="role">
                    <option value="user" selected>User (Mahasiswa)</option>
                    <option value="admin">Admin</option>
                </select>
                <label for="role">Role</label>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Informasi Akademik</h5>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="npm" name="npm" placeholder="NPM (Nomor Pokok Mahasiswa)">
                <label for="npm">NPM (Nomor Pokok Mahasiswa)</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="program_studi" name="program_studi" placeholder="Program Studi">
                <label for="program_studi">Program Studi</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Jurusan">
                <label for="jurusan">Jurusan</label>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-5">
                <a href="/admin/users" class="cancel-link">Batal</a>
                <button type="submit" class="btn btn-save-primary">
                    <i class="fas fa-save me-2"></i>Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>
