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
                <h5>Ubah Data Servis</h5>
            </div>
            <div class="card-body">
                <?php   
                    include '../../actions/service/show.php';
                ?>
                <form action="../../actions/service/update.php?id=<?= $service->id?>" method="POST"
                    enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan</label>
                        <input type="text" name="job" class="form-control" id="jobInput"
                            placeholder="Masukan yang dikerjakan...." required value="<?=$service->job?>">
                    </div>

                    <div class="mb-3">
                        <img class="w-25" src="../../../storages/service/<?=$service->icon?>" alt="">
                        <label for="iconInput" class="form-label">Pilih Icon</label>
                        <input type="file" name="icon" class="form-control" id="iconInput">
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