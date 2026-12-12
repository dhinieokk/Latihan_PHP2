<div class="container-fluid p-0">
    <!-- Button tambah data -->
    <button type="button" class="btn btn-udinus rounded-4 fw-bold px-4 py-2 mb-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Article
    </button>
    <div class="row">
        <div class="table-responsive rounded-4 shadow-sm border bg-white p-3">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-white" style="background-color: var(--udinus-blue);">
                    <tr>
                        <th class="py-3">No</th>
                        <th class="py-3 w-25">Judul</th>
                        <th class="py-3 w-50">Isi</th>
                        <th class="py-3 w-25">Gambar</th>
                        <th class="py-3 text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                    $hasil = $conn->query($sql);

                    $no = 1;
                    while ($row = $hasil->fetch_assoc()) {
                    ?>
                        <tr>
                            <td class="fw-bold text-udinus"><?= $no++ ?></td>
                            <td>
                                <strong class="text-udinus fs-6"><?= htmlspecialchars($row["judul"]) ?></strong>
                                <br><small class="text-muted"><i class="bi bi-calendar-event me-1 text-gold"></i><?= $row["tanggal"] ?></small>
                                <br><small class="text-muted"><i class="bi bi-person me-1 text-gold"></i><?= htmlspecialchars($row["username"]) ?></small>
                            </td>
                            <td><span class="text-secondary small"><?= htmlspecialchars($row["isi"]) ?></span></td>
                            <td>
                                <?php
                                if ($row["gambar"] != '') {
                                    if (file_exists('img/' . $row["gambar"])) {
                                        echo '<img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid rounded-3 shadow-sm" style="max-height: 100px; object-fit: cover;" alt="Gambar Artikel">';
                                    }
                                }
                                ?>
                            </td>
                            <td class="text-center">
                                <a href="#" title="edit" class="btn btn-sm btn-outline-warning rounded-circle me-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil-fill"></i></a>
                                <a href="#" title="delete" class="btn btn-sm btn-outline-danger rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-trash-fill"></i></a>

                                <!-- Awal Modal Edit -->
                                <div class="modal fade text-start" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabelEdit<?= $row["id"] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0 shadow-lg">
                                            <div class="modal-header bg-udinus text-white rounded-top-4" style="border-bottom: 3px solid var(--udinus-gold);">
                                                <h1 class="modal-title fs-5 fw-bold" id="staticBackdropLabelEdit<?= $row["id"] ?>"><i class="bi bi-pencil-square text-gold me-2"></i>Edit Article</h1>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="" enctype="multipart/form-data">
                                                <div class="modal-body p-4">
                                                    <div class="mb-3">
                                                        <label for="judul" class="form-label fw-semibold text-udinus">Judul</label>
                                                        <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                                        <input type="text" class="form-control rounded-3" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= htmlspecialchars($row["judul"]) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="isi" class="form-label fw-semibold text-udinus">Isi</label>
                                                        <textarea class="form-control rounded-3" rows="4" placeholder="Tuliskan Isi Artikel" name="isi" required><?= htmlspecialchars($row["isi"]) ?></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="gambar" class="form-label fw-semibold text-udinus">Ganti Gambar</label>
                                                        <input type="file" class="form-control rounded-3" name="gambar">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold text-udinus d-block">Gambar Lama</label>
                                                        <?php
                                                        if ($row["gambar"] != '') {
                                                            if (file_exists('img/' . $row["gambar"])) {
                                                                echo '<img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid rounded-3 shadow-sm border" style="max-height: 120px;" alt="Gambar Artikel">';
                                                            }
                                                        }
                                                        ?>
                                                        <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row["gambar"]) ?>">
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top-0 px-4 pb-4">
                                                    <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                                                    <input type="submit" value="Simpan Changes" name="simpan" class="btn btn-udinus rounded-3 fw-bold px-4">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Akhir Modal Edit -->

                                <!-- Awal Modal Hapus -->
                                <div class="modal fade text-start" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabelHapus<?= $row["id"] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0 shadow-lg">
                                            <div class="modal-header bg-danger text-white rounded-top-4">
                                                <h1 class="modal-title fs-5 fw-bold" id="staticBackdropLabelHapus<?= $row["id"] ?>"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Article</h1>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="" enctype="multipart/form-data">
                                                <div class="modal-body p-4 text-center">
                                                    <i class="bi bi-trash text-danger display-3 mb-3 d-block"></i>
                                                    <p class="fs-6 text-dark mb-0">Yakin akan menghapus artikel<br><strong class="text-udinus">"<?= htmlspecialchars($row["judul"]) ?>"</strong>?</p>
                                                    <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                                    <input type="hidden" name="gambar" value="<?= htmlspecialchars($row["gambar"]) ?>">
                                                </div>
                                                <div class="modal-footer border-top-0 justify-content-center pb-4">
                                                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                                    <input type="submit" value="Hapus" name="hapus" class="btn btn-danger rounded-3 fw-bold px-4">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Akhir Modal Hapus -->
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Awal Modal Tambah -->
        <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow-lg">
                    <div class="modal-header bg-udinus text-white rounded-top-4" style="border-bottom: 3px solid var(--udinus-gold);">
                        <h1 class="modal-title fs-5 fw-bold" id="modalTambahLabel"><i class="bi bi-plus-circle text-gold me-2"></i>Tambah Article</h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label for="judul" class="form-label fw-semibold text-udinus">Judul</label>
                                <input type="text" class="form-control rounded-3" name="judul" placeholder="Tuliskan Judul Artikel" required>
                            </div>
                            <div class="mb-3">
                                <label for="isi" class="form-label fw-semibold text-udinus">Isi</label>
                                <textarea class="form-control rounded-3" rows="4" placeholder="Tuliskan Isi Artikel" name="isi" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="gambar" class="form-label fw-semibold text-udinus">Gambar</label>
                                <input type="file" class="form-control rounded-3" name="gambar">
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 px-4 pb-4">
                            <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                            <input type="submit" value="Simpan" name="simpan" class="btn btn-udinus rounded-3 fw-bold px-4">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Tambah -->
    </div>
</div>

<?php
include "upload_foto.php";

//jika tombol simpan diklik
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    //jika ada file baru yang dikirim  
    if ($nama_gambar != '') {
        //panggil function upload_foto untuk cek detail file yg diupload user
        //function ini memiliki keluaran sebuah array yang berisi status dan message
        $cek_upload = upload_foto($_FILES["gambar"]);

        //cek status upload file hasilnya true/false
        if ($cek_upload['status']) {
            //jika true maka message berisi nama file gambar
            $gambar = $cek_upload['message'];
        } else {
            //jika false maka message berisi pesan error, tampilkan dalam alert
            echo "<script>
                alert('" . $cek_upload['message'] . "');
                document.location='admin.php?page=article';
            </script>";
            die;
        }
    }

    //cek apakah ada id yang dikirimkan dari form
    if (isset($_POST['id'])) {
        //jika ada id, lakukan update data dengan id tersebut
        $id = $_POST['id'];

        if ($nama_gambar == '') {
            //jika tidak ganti gambar
            $gambar = $_POST['gambar_lama'];
        } else {
            //jika ganti gambar, hapus gambar lama
            if (!empty($_POST['gambar_lama']) && file_exists("img/" . $_POST['gambar_lama'])) {
                unlink("img/" . $_POST['gambar_lama']);
            }
        }

        $stmt = $conn->prepare("UPDATE article 
                                SET 
                                judul = ?,
                                isi = ?,
                                gambar = ?,
                                tanggal = ?,
                                username = ?
                                WHERE id = ?");

        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
    } else {
        //jika tidak ada id, lakukan insert data baru
        $stmt = $conn->prepare("INSERT INTO article (judul,isi,gambar,tanggal,username)
                                VALUES (?,?,?,?,?)");

        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=article';
        </script>";
    } else {
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=article';
        </script>";
    }

    $stmt->close();
    $conn->close();
}

//jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar != '' && file_exists("img/" . $gambar)) {
        //hapus file gambar dari folder /img
        unlink("img/" . $gambar);
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id = ?");

    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=article';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=article';
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
