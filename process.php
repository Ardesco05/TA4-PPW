<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                // Validasi server-side
                $errors = [];
                
                if (empty($_POST['name'])) {
                    $errors[] = 'Nama harus diisi!';
                }
                if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Email harus valid!';
                }
                if (empty($_POST['phone'])) {
                    $errors[] = 'Nomor telepon harus diisi!';
                }
                if (empty($_POST['company'])) {
                    $errors[] = 'Perusahaan harus diisi!';
                }
                
                if (empty($errors)) {
                    $newContact = [
                        'name' => htmlspecialchars(trim($_POST['name'])),
                        'email' => htmlspecialchars(trim($_POST['email'])),
                        'phone' => htmlspecialchars(trim($_POST['phone'])),
                        'company' => htmlspecialchars(trim($_POST['company']))
                    ];
                    $_SESSION['contacts'][] = $newContact;
                    $_SESSION['success_message'] = 'Kontak berhasil ditambahkan!';
                } else {
                    $_SESSION['error_message'] = implode('<br>', $errors);
                }
                
                header('Location: index.php');
                exit;
                break;
            
            case 'edit':
                $editIndex = intval($_POST['index']);
                
                // Validasi server-side
                $errors = [];
                
                if (empty($_POST['name'])) {
                    $errors[] = 'Nama harus diisi!';
                }
                if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Email harus valid!';
                }
                if (empty($_POST['phone'])) {
                    $errors[] = 'Nomor telepon harus diisi!';
                }
                if (empty($_POST['company'])) {
                    $errors[] = 'Perusahaan harus diisi!';
                }
                
                if (empty($errors) && isset($_SESSION['contacts'][$editIndex])) {
                    $_SESSION['contacts'][$editIndex] = [
                        'name' => htmlspecialchars(trim($_POST['name'])),
                        'email' => htmlspecialchars(trim($_POST['email'])),
                        'phone' => htmlspecialchars(trim($_POST['phone'])),
                        'company' => htmlspecialchars(trim($_POST['company']))
                    ];
                    $_SESSION['success_message'] = 'Kontak berhasil diperbarui!';
                } else {
                    $_SESSION['error_message'] = implode('<br>', $errors);
                    header('Location: index.php?edit=' . $editIndex);
                    exit;
                }
                
                header('Location: index.php');
                exit;
                break;
            
            case 'delete':
                $deleteIndex = intval($_POST['index']);
                if (isset($_SESSION['contacts'][$deleteIndex])) {
                    array_splice($_SESSION['contacts'], $deleteIndex, 1);
                    $_SESSION['success_message'] = 'Kontak berhasil dihapus!';
                }
                header('Location: index.php');
                exit;
                break;
        }
    }
}
?>