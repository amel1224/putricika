<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama     = htmlspecialchars($_POST['nama_tugas']);
    $desk     = htmlspecialchars($_POST['deskripsi']);
    $prio     = $_POST['prioritas'];
    $deadline = $_POST['deadline'];
    $status   = $_POST['status'];

    if (!empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE tasks SET nama_tugas=?, deskripsi=?, prioritas=?, deadline=?, status=? WHERE id=?");
        $stmt->bind_param("sssssi", $nama, $desk, $prio, $deadline, $status, $id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO tasks (nama_tugas, deskripsi, prioritas, deadline, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama, $desk, $prio, $deadline, $status);
        $stmt->execute();
    }
    header("Location: todo.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM tasks WHERE id=$id");
    header("Location: todo.php");
    exit;
}

if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $currentStatus = $_GET['status'];
    $newStatus = ($currentStatus == 'Belum Selesai') ? 'Selesai' : 'Belum Selesai';
    
    $stmt = $conn->prepare("UPDATE tasks SET status=? WHERE id=?");
    $stmt->bind_param("si", $newStatus, $id);
    $stmt->execute();

    header("Location: todo.php");
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM tasks WHERE id=$id");
    if ($res->num_rows > 0) {
        $editData = $res->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            padding: 40px;
            margin: 0;
        }

        h2 {
            text-align: center;
            color: #1e3c72;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .form {
            width: 70%;
            margin: auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            animation: fadeIn 0.8s ease-in-out;
        }

        input, select, textarea, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            background: linear-gradient(90deg, #4facfe, #00f2fe);
            color: white;
            border: none;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        button:hover {
            background: linear-gradient(90deg, #00f2fe, #4facfe);
            transform: scale(1.05);
        }

        table {
            width: 90%;
            margin: 40px auto;
            border-collapse: collapse;
            background: rgba(255,255,255,0.95);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: linear-gradient(90deg, #4facfe, #00f2fe);
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: rgba(0,0,0,0.05);
        }

        .action-group {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .action-btn {
            padding: 6px 14px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            min-width: 70px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background-color: #42a5f5;
        }

        .delete-btn {
            background-color: #ef5350;
        }

        .edit-btn:hover {
            background-color: #1e88e5;
            transform: scale(1.05);
        }

        .delete-btn:hover {
            background-color: #e53935;
            transform: scale(1.05);
        }

        .status-btn {
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .status-belum {
            background-color: #ff9800;
        }

        .status-selesai {
            background-color: #4caf50;
        }

        .status-btn:hover {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .form, table {
                width: 95%;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>


<div class="form">
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $editData ? $editData['id'] : '' ?>">
        <input type="hidden" name="status" value="<?= $editData ? $editData['status'] : 'Belum Selesai' ?>">

        <label>Nama Tugas:</label>
        <input type="text" name="nama_tugas" value="<?= $editData ? $editData['nama_tugas'] : '' ?>" required>

        <label>Deskripsi:</label>
        <textarea name="deskripsi" rows="3"><?= $editData ? $editData['deskripsi'] : '' ?></textarea>

        <label>Prioritas:</label>
        <select name="prioritas" required>
            <option value="Tinggi" <?= ($editData && $editData['prioritas'] == 'Tinggi') ? 'selected' : '' ?>>Tinggi</option>
            <option value="Sedang" <?= ($editData && $editData['prioritas'] == 'Sedang') ? 'selected' : '' ?>>Sedang</option>
            <option value="Rendah" <?= ($editData && $editData['prioritas'] == 'Rendah') ? 'selected' : '' ?>>Rendah</option>
        </select>

        <label>Deadline:</label>
        <input type="date" name="deadline" value="<?= $editData ? $editData['deadline'] : '' ?>" required>

        <button type="submit" name="submit"><?= $editData ? 'Update' : 'Tambah Tugas' ?></button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Tugas</th>
            <th>Deskripsi</th>
            <th>Prioritas</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
        $no = 1;
        while ($row = $result->fetch_assoc()) {
            $statusClass = $row['status'] == 'Selesai' ? 'status-selesai' : 'status-belum';
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['nama_tugas']}</td>
                    <td>{$row['deskripsi']}</td>
                    <td>{$row['prioritas']}</td>
                    <td>{$row['deadline']}</td>
                    <td>
                        <a href='?status={$row['status']}&id={$row['id']}' class='status-btn {$statusClass}' onclick='return confirm(\"Ubah status tugas ini?\")'>
                            {$row['status']}
                        </a>
                    </td>
                    <td>
                        <div class='action-group'>
                            <a href='?edit={$row['id']}' class='action-btn edit-btn'>Edit</a>
                            <a href='?hapus={$row['id']}' class='action-btn delete-btn' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                        </div>
                    </td>
                  </tr>";
            $no++;
        }
        ?>
    </tbody>
</table>

<script>
    const deadlineInput = document.querySelector('input[name="deadline"]');
    deadlineInput.addEventListener('change', function () {
        const selectedDate = new Date(this.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (selectedDate < today) {
            alert("⚠️ Peringatan: Tanggal yang kamu pilih sudah lewat.");
        }
    });
</script>

</body>
</html>
