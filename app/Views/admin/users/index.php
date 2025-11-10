<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- Awal: Custom CSS Lanjutan -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #F8F9FC;
    }

    /* Header Halaman */
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        padding-bottom: 1rem; border-bottom: 1px solid #e3e6f0;
    }
    .page-title { font-size: 1.75rem; font-weight: 700; color: #2c3e50; }
    .page-subtitle { font-size: 0.9rem; color: #7f8c8d; margin-top: 0.25rem; }
    
    /* Tabel Utama */
    .main-card {
        border: none; border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    
    .table-controls { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding: 1.25rem;}
    .search-form .form-control { border-radius: 20px; padding-left: 2.5rem; }
    .search-form .fa-search { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #bdc3c7; }

    .table thead th { background-color: #F8F9FC; border: none; color: #7f8c8d; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; padding-top: 1rem; padding-bottom: 1rem;}
    .table tbody tr { border-bottom: 1px solid #f0f0f0; }
    .table tbody tr:last-child { border-bottom: none; }
    .table tbody td { border: none; vertical-align: middle; padding: 1rem 1.25rem; }

    /* Elemen Kustom di Tabel */
    .user-info { display: flex; align-items: center; }
    .user-avatar { width: 40px; height: 40px; border-radius: 50%; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; margin-right: 12px; }
    .badge-role {
        padding: 0.4em 0.8em;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
    }
    .role-admin { background-color: #e8f5e9; color: #4caf50; }
    .role-user { background-color: #e3f2fd; color: #2196f3; }
    .role-super-admin { background-color: #fce4ec; color: #d81b60; border: 1px solid #d81b60;}
    
    .btn-aksi-container { display: flex; gap: 0.5rem; justify-content: flex-end;}
    .btn-aksi { padding: 0.5rem 1rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 600; transition: all 0.2s ease; border: none; }
    .btn-aksi-warning { background-color: #fff8e7; color: #f39c12; }
    .btn-aksi-danger { background-color: #ffeaef; color: #e74c3c; }
    .btn-aksi:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
</style>
<!-- Akhir: Custom CSS Lanjutan -->

<div class="container-fluid px-4">
    <!-- Header Halaman -->
    <div class="page-header mt-4 mb-4">
        <div>
            <h1 class="page-title"><i class="fas fa-users-cog me-2"></i>Manajemen Pengguna</h1>
            <p class="page-subtitle">Kelola akun, peran, dan hak akses untuk semua pengguna sistem.</p>
        </div>
    </div>

    <!-- Tabel Utama -->
    <div class="card main-card mb-4">
        <div class="table-controls">
             <div class="search-form position-relative">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari pengguna...">
            </div>
            <a href="/admin/users/create" class="btn btn-primary"><i class="fas fa-user-plus me-2"></i> Tambah Pengguna Baru</a>
        </div>

        <div class="table-responsive">
            <table id="usersTable" class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($users as $user) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td>
                                <div class="user-info">
                                    <?php 
                                        $nama = $user['nama_lengkap'];
                                        $inisial = strtoupper(substr($nama, 0, 1));
                                    ?>
                                    <div class="user-avatar" style="background-color: #<?= substr(md5($nama), 0, 6); ?>;"><?= $inisial ?></div>
                                    <span class="font-weight-bold text-dark"><?= $nama; ?></span>
                                </div>
                            </td>
                            <td><?= $user['username']; ?></td>
                            <td>
                                <?php if ($user['username'] == 'admin'): ?>
                                    <span class="badge-role role-super-admin">Admin Inti</span>
                                <?php elseif ($user['role'] == 'admin'): ?>
                                    <span class="badge-role role-admin">Admin</span>
                                <?php else: ?>
                                    <span class="badge-role role-user">User</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-aksi-container">
                                    <a href="/admin/users/edit/<?= $user['id']; ?>" class="btn btn-aksi btn-aksi-warning"><i class="fas fa-edit"></i> <span>Edit</span></a>
                                    
                                    <?php if ($user['username'] != 'admin'): ?>
                                        <a href="/admin/users/delete/<?= $user['id']; ?>" class="btn btn-aksi btn-aksi-danger" onclick="return confirm('Anda yakin ingin menghapus pengguna ini?')"><i class="fas fa-trash"></i> <span>Hapus</span></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- JavaScript untuk fungsionalitas pencarian -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('usersTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        for (let i = 0; i < rows.length; i++) {
            let cells = rows[i].getElementsByTagName('td');
            let found = false;
            for (let j = 0; j < cells.length - 1; j++) {
                if (cells[j] && cells[j].textContent.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
            rows[i].style.display = found ? "" : "none";
        }
    });
});
</script>

<?= $this->endSection(); ?>

