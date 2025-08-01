<?php
include '../config/koneksi.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Fungsi untuk upload file
function uploadFoto($file) {
    $target_dir = "../uploads/berita/";
    
    // Buat folder jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Cek apakah file adalah gambar
    $allowed_types = array("jpg", "jpeg", "png", "gif");
    if (!in_array($file_extension, $allowed_types)) {
        return array('success' => false, 'message' => 'Tipe file tidak diizinkan. Hanya JPG, JPEG, PNG & GIF yang diperbolehkan.');
    }
    
    // Cek ukuran file (maksimal 5MB)
    if ($file["size"] > 5000000) {
        return array('success' => false, 'message' => 'File terlalu besar. Maksimal 5MB.');
    }
    
    // Upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return array('success' => true, 'filename' => $new_filename);
    } else {
        return array('success' => false, 'message' => 'Gagal mengupload file.');
    }
}

// Tambah berita
if (isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $foto = '';

    if (!empty($judul) && !empty($isi)) {
        // Cek apakah ada file yang diupload
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $upload_result = uploadFoto($_FILES['foto']);
            if ($upload_result['success']) {
                $foto = $upload_result['filename'];
            } else {
                $message = $upload_result['message'];
            }
        }
        
        if (empty($message)) {
            $query = "INSERT INTO berita (judul, isi, foto, tanggal) VALUES ('$judul', '$isi', '$foto', CURDATE())";
            mysqli_query($koneksi, $query);
            $message = "Berita berhasil ditambahkan!";
        }
    } else {
        $message = "Judul dan isi berita tidak boleh kosong!";
    }
}

// Simpan Edit
if (isset($_POST['simpan_edit'])) {
    $id = intval($_POST['id']);
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $foto_lama = $_POST['foto_lama']; // Foto yang sudah ada
    $foto = $foto_lama; // Default gunakan foto lama
    
    if (!empty($judul) && !empty($isi)) {
        // Cek apakah ada file baru yang diupload
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $upload_result = uploadFoto($_FILES['foto']);
            if ($upload_result['success']) {
                // Hapus foto lama jika ada
                if (!empty($foto_lama) && file_exists("../uploads/berita/" . $foto_lama)) {
                    unlink("../uploads/berita/" . $foto_lama);
                }
                $foto = $upload_result['filename'];
            } else {
                $message = $upload_result['message'];
            }
        }
        
        if (empty($message)) {
            $query = "UPDATE berita SET judul='$judul', isi='$isi', foto='$foto' WHERE id=$id";
            mysqli_query($koneksi, $query);
            $message = "Berita berhasil diupdate!";
            header("Location: berita_crud.php");
            exit;
        }
    } else {
        $message = "Judul dan isi berita tidak boleh kosong!";
    }
}

// Hapus berita
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    
    // Ambil data foto sebelum menghapus
    $result = mysqli_query($koneksi, "SELECT foto FROM berita WHERE id=$id");
    if ($row = mysqli_fetch_assoc($result)) {
        // Hapus file foto jika ada
        if (!empty($row['foto']) && file_exists("../uploads/berita/" . $row['foto'])) {
            unlink("../uploads/berita/" . $row['foto']);
        }
    }
    
    mysqli_query($koneksi, "DELETE FROM berita WHERE id=$id");
    $message = "Berita berhasil dihapus!";
}

// Ambil data untuk edit
$edit_mode = false;
$edit_data = ['id' => '', 'judul' => '', 'isi' => '', 'foto' => ''];
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = intval($_GET['edit']);
    $result = mysqli_query($koneksi, "SELECT * FROM berita WHERE id=$id");
    if (mysqli_num_rows($result) === 1) {
        $edit_data = mysqli_fetch_assoc($result);
    } else {
        $message = "Data tidak ditemukan.";
        $edit_mode = false;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Berita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            padding: 0px;
            background-color: #f5f7fa;
            color: #333;
            min-height: 100vh;
        }

        .navbar {
            background-color: #1f2937;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .navbar .logo a {
            color: white;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar .nav-links {
            display: flex;
            gap: 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        .navbar a:hover {
            color: #facc15;
            transition: 0.3s;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h2, h3 {
            color: #1f2937;
        }

        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type="file"] {
            padding: 8px;
        }

        button {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #2563eb;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            background: #d1fae5;
            border: 1px solid #10b981;
            color: #065f46;
            border-radius: 6px;
        }

        .berita-item {
            border-bottom: 1px solid #ddd;
            padding: 15px 0;
        }

        .berita-item a {
            color: #ef4444;
            text-decoration: none;
            margin-left: 10px;
        }

        .berita-item a.edit {
            color: #3b82f6;
        }

        .berita-foto {
            max-width: 200px;
            height: auto;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .current-photo {
            margin: 10px 0;
        }

        .current-photo img {
            max-width: 150px;
            height: auto;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .photo-label {
            font-size: 0.9em;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .logout-link {
            float: right;
            margin-bottom: 10px;
            font-size: 0.9em;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                padding: 15px 20px;
            }

            .navbar .nav-links {
                flex-direction: column;
                gap: 10px;
                width: 100%;
                margin-top: 10px;
            }

            .container {
                margin: 20px;
                padding: 20px;
            }

            .logout-link {
                float: none;
                text-align: right;
                display: block;
                margin-bottom: 10px;
            }

            h2 {
                font-size: 1.6em;
            }

            h3 {
                font-size: 1.3em;
            }

            button {
                width: 100%;
                padding: 12px;
            }

            .berita-foto {
                max-width: 150px;
            }

            .current-photo img {
                max-width: 100px;
            }
        }
    </style>
</head>

<body>

 <div class="navbar">
        <div class="logo"><a href="dashboard.php">Dashboard Admin</a></div>
        <div class="nav-links">
            <a href="berita_crud.php">Kelola Berita</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <a href="logout.php" class="logout-link">Logout</a>
        <h2>Kelola Berita</h2>

        <?php if (!empty($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <h3><?php echo $edit_mode ? "Edit Berita" : "Tambah Berita"; ?></h3>
        <form method="post" enctype="multipart/form-data">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                <input type="hidden" name="foto_lama" value="<?php echo $edit_data['foto']; ?>">
            <?php endif; ?>
            
            <input type="text" name="judul" placeholder="Judul Berita" required value="<?php echo htmlspecialchars($edit_data['judul']); ?>">
            <textarea name="isi" rows="5" placeholder="Isi Berita" required><?php echo htmlspecialchars($edit_data['isi']); ?></textarea>
            
            <?php if ($edit_mode && !empty($edit_data['foto'])): ?>
                <div class="current-photo">
                    <div class="photo-label">Foto saat ini:</div>
                    <img src="../uploads/berita/<?php echo $edit_data['foto']; ?>" alt="Foto berita">
                </div>
            <?php endif; ?>
            
            <div class="photo-label"><?php echo $edit_mode ? 'Upload foto baru (opsional):' : 'Upload foto (opsional):'; ?></div>
            <input type="file" name="foto" accept="image/*">
            <small style="color: #6b7280;">Format yang diperbolehkan: JPG, JPEG, PNG, GIF. Maksimal 5MB.</small>
            
            <button type="submit" name="<?php echo $edit_mode ? 'simpan_edit' : 'tambah'; ?>">
                <?php echo $edit_mode ? 'Simpan Perubahan' : 'Simpan'; ?>
            </button>
        </form>

        <h3>Daftar Berita</h3>
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id DESC");
        if (mysqli_num_rows($data) > 0):
            while ($d = mysqli_fetch_assoc($data)):
        ?>
            <div class="berita-item">
                <strong><?php echo htmlspecialchars($d['judul']); ?></strong>
                <a href="?edit=<?php echo $d['id']; ?>" class="edit">Edit</a>
                <a href="?hapus=<?php echo $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                
                <?php if (!empty($d['foto'])): ?>
                    <div>
                        <img src="../uploads/berita/<?php echo $d['foto']; ?>" alt="Foto berita" class="berita-foto">
                    </div>
                <?php endif; ?>
                
                <div style="font-size: 0.9em; color: #6b7280; margin-top: 10px;">
                    <?php echo $d['tanggal']; ?>
                </div>
            </div>
        <?php
            endwhile;
        else:
            echo "<p>Tidak ada berita.</p>";
        endif;
        ?>
    </div>
</body>
</html>