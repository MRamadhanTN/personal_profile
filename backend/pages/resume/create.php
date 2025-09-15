<?php
  include '../../partials/header.php';
  include '../../partials/sidebar.php';
  include '../../partials/navbar.php';
?>


<!-- content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Tambah Data Riwayat Pekerjaan dan Pnedidikan</h5>
            </div>
            <div class="card-body">
                <form action="../../actions/resume/store.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="dateInput" class="form-label">Tahun</label>
                        <input type="text" name="date" class="form-control" id="dateInput"
                            placeholder="Contoh 2016 : 2017...." required>
                    </div>

                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan/Pendidikan</label>
                        <input type="text" name="job" class="form-control" id="jobInput"
                            placeholder="Masukkan Riwayat Pekerjaan/Pendidikan...." required>
                    </div>

                    <div class="mb-3">
                        <label for="placeInput" class="form-label">Tempat</label>
                        <input type="text" name="place" class="form-control" id="placeInput"
                            placeholder="Tempat Kerja/Pendidikan...." required>
                    </div>

                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" class="form-control"
                            placeholder="Masukan deksirpsi" rows="5"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success" name="tombol">Tambah</button>
                    <a href="./index.php" class="btn btn-primary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>