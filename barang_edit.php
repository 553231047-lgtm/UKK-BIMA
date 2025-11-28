<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);


$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_barang   = trim($_POST['nama_barang']);
    $jenis_barang  = trim($_POST['jenis_barang']);
    $kode_barang   = trim($_POST['kode_barang']);
    $jumlah        = (int)$_POST['jumlah'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    $foto = $data['foto']; 


    if (!empty($_FILES['foto']['name'])) {
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $new_foto = 'foto_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        $target_file = $upload_dir . $new_foto;

        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array($ext, $allowed)) {
            $error = "Format foto harus JPG/PNG/GIF.";
        } else {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
          
                if (!empty($foto) && file_exists($upload_dir.$foto)) {
                    unlink($upload_dir.$foto);
                }
                $foto = $new_foto;
            } else {
                $error = "Gagal upload foto.";
            }
        }
    }

    if ($error === '') {
        $stmt = $mysqli->prepare("UPDATE barang SET 
            nama_barang = ?, 
            Jenis_barang = ?, 
            kode_barang = ?, 
            jumlah = ?, 
            tanggal_masuk = ?, 
            foto = ?
            WHERE id_barang = ?");
        $stmt->bind_param(
            "sssissi",
            $nama_barang,
            $jenis_barang,
            $kode_barang,
            $jumlah,
            $tanggal_masuk,
            $foto,
            $id
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal update: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Barang</title>
    <style>
      
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

       
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif; 
            background: linear-gradient(135deg, #626bf0ff 0%, #bae1ff 100%); 
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }


        body > * {
            background: rgba(255, 255, 255, 0.9); 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); 
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            border: 2px solid #ffb3ba; 
        }

        h2 {
            color: #1b3e9cff; 
            margin-bottom: 20px;
            font-size: 2em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        
        p[style*="color:red"] {
            color: #d63384; 
            background: #fce4ec; 
            border: 1px solid #f8bbd9;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            color: #4fc3f7; 
            margin-bottom: 5px;
            font-weight: bold;
            text-align: left;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"] {
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #bae1ff; 
            border-radius: 15px; 
            font-size: 1em;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        input[type="file"]:focus {
            border-color: #ff69b4; 
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.5); 
        }

  
        img {
            width: 100px;
            height: auto;
            border-radius: 10px;
            border: 2px solid #ffb3ba; 
            margin-bottom: 10px;
        }

      
        span {
            color: gray;
            font-style: italic;
            margin-bottom: 10px;
            display: block;
        }

      
        button[type="submit"],
        button[type="button"] {
            background: linear-gradient(45deg, #ff69b4, #ffb3ba); 
            color: white;
            border: none;
            border-radius: 25px; 
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
            margin: 5px;
        }

        button[type="submit"]:hover,
        button[type="button"]:hover {
            background: linear-gradient(45deg, #4fc3f7, #bae1ff); 
            transform: translateY(-2px); /* Efek lift */
            box-shadow: 0 7px 20px rgba(79, 195, 247, 0.4);
        }

        button[type="submit"]:active,
        button[type="button"]:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            body > * {
                padding: 20px;
                margin: 20px;
            }
            
            h2 {
                font-size: 1.5em;
            }
            
            input[type="text"],
            input[type="number"],
            input[type="date"],
            input[type="file"] {
                padding: 10px;
            }
            
            img {
                width: 80px;
            }
            
            button[type="submit"],
            button[type="button"] {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
<h2>Edit Barang</h2>

<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Nama Barang</label><br>
    <input type="text" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang']) ?>" required><br><br>

    <label>Jenis Barang</label><br>
    <input type="text" name="jenis_barang" value="<?= htmlspecialchars($data['jenis_barang']) ?>" required><br><br>

    <label>Kode Barang</label><br>
    <input type="text" name="kode_barang" value="<?= htmlspecialchars($data['kode_barang']) ?>" required><br><br>

    <label>Jumlah</label><br>
    <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" required><br><br>

    <label>Tanggal Masuk</label><br>
    <input type="date" name="tanggal_masuk" value="<?= $data['tanggal_masuk'] ?>" required><br><br>

    <label>Foto Barang</label><br>
    <?php if (!empty($data['foto']) && file_exists(__DIR__.'/uploads/'.$data['foto'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" style="width:100px;"><br>
    <?php else: ?>
        <span>(Tidak ada foto)</span><br>
    <?php endif; ?>
    <input type="file" name="foto" accept="image/*"><br><br>

    <button type="submit">Update</button>
    <button type="button" onclick="window.location.href='index.php'">Kembali</button>
</form>
</body>
</html>