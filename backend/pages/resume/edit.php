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
                <h5>Ubah Riwayat Pekerjaan/Pendidikan</h5>
            </div>
            <div class="card-body">
                <?php   
                    include '../../actions/resume/show.php';
                ?>
                <form action="../../actions/resume/update.php?id=<?= $resume->id?>" method="POST"
                    enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="dateInput" class="form-label">Tahun</label>
                        <input type="text" name="date" class="form-control" id="dateInput"
                            placeholder="Contoh 2016 : 2017...." required value="<?=$resume->date?>">
                    </div>

                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Riwayat Pekerjaan/Pendidikan</label>
                        <input type="text" name="job" class="form-control" id="jobInput"
                            placeholder="Masukkan Riwayat Pekerjaan/Pendidikan...." required value="<?=$resume->job?>">
                    </div>

                    <div class="mb-3">
                        <label for="placeInput" class="form-label">Tempat</label>
                        <input type="text" name="place" class="form-control" id="placeInput"
                            placeholder="Masukkan lokasi pekerjaan/pendidikan...." required value="<?=$resume->place?>">
                    </div>

                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" class="form-control"
                            placeholder="Masukan deskripsi pekerjaan/pendidikan"
                            rows="5"><?=$resume->description?></textarea>
                    </div>

                    <button type="submit" class="btn btn-success" name="tombol">Simpan</button>
                    <a href="./index.php" class="btn btn-primary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>