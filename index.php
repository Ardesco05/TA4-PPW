<?php
require_once 'config.php';
$editMode = false;
$editIndex = -1;
$editContact = ['name' => '', 'email' => '', 'phone' => '', 'company' => ''];

if (isset($_GET['edit'])) {
    $editIndex = intval($_GET['edit']);
    if (isset($_SESSION['contacts'][$editIndex])) {
        $editMode = true;
        $editContact = $_SESSION['contacts'][$editIndex];
    }
}

$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
$errorMessage = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Espada - Contact Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="espada-container">
        <div class="header-section">
            <h1 class="company-title">LA ESPADA</h1>
            <p class="company-subtitle">CONTACT MANAGEMENT</p>
            <div class="espada-divider"></div>
        </div>

        <?php if ($successMessage): ?>
        <div class="alert alert-success espada-alert" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $successMessage; ?>
        </div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
        <div class="alert alert-danger espada-alert-error" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $errorMessage; ?>
        </div>
        <?php endif; ?>

        <div class="espada-card">
            <h3 class="section-title">
                <i class="fas fa-user-plus"></i> 
                <?php echo $editMode ? 'Edit Kontak' : 'Tambah Kontak Baru'; ?>
            </h3>
            <form method="POST" action="process.php">
                <input type="hidden" name="action" value="<?php echo $editMode ? 'edit' : 'add'; ?>">
                <?php if ($editMode): ?>
                <input type="hidden" name="index" value="<?php echo $editIndex; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i> Nama Lengkap *
                        </label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo htmlspecialchars($editContact['name']); ?>" 
                               placeholder="Masukkan nama lengkap" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email *
                        </label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($editContact['email']); ?>" 
                               placeholder="contoh@email.com" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">
                            <i class="fas fa-phone"></i> Nomor Telepon *
                        </label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($editContact['phone']); ?>" 
                               placeholder="08xxxxxxxxxx" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="company" class="form-label">
                            <i class="fas fa-building"></i> Perusahaan *
                        </label>
                        <input type="text" class="form-control" id="company" name="company" 
                               value="<?php echo htmlspecialchars($editContact['company']); ?>" 
                               placeholder="Nama perusahaan" required>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-espada">
                        <i class="fas fa-save"></i> 
                        <?php echo $editMode ? 'Update Kontak' : 'Simpan Kontak'; ?>
                    </button>
                    <?php if ($editMode): ?>
                    <a href="index.php" class="btn btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="espada-card">
            <h3 class="section-title">
                <i class="fas fa-address-book"></i> Daftar Kontak 
                <span class="badge bg-danger"><?php echo count($_SESSION['contacts']); ?></span>
            </h3>
            
            <?php if (empty($_SESSION['contacts'])): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada kontak tersimpan</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table espada-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th><i class="fas fa-user"></i> Nama</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> Telepon</th>
                            <th><i class="fas fa-building"></i> Perusahaan</th>
                            <th><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['contacts'] as $index => $contact): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td class="contact-name"><?php echo htmlspecialchars($contact['name']); ?></td>
                            <td><?php echo htmlspecialchars($contact['email']); ?></td>
                            <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                            <td><?php echo htmlspecialchars($contact['company']); ?></td>
                            <td>
                                <a href="index.php?edit=<?php echo $index; ?>" class="btn btn-sm btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="process.php" style="display:inline;" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus kontak ini?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                                    <button type="submit" class="btn btn-sm btn-delete" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <div class="footer-section">
            <p>© 2025 La Espada | Powered by ESPADA</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>