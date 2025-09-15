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
                <h5>Detail Data Projek</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../actions/project/show.php';
                ?>
                <form action="../../actions/project/update.php?id=<?= $project->id ?>" method="POST"
                    enctype="multipart/form-data">

                    <div class="mb-3">
                        <label for="titleInput" class="form-label">Judul</label>
                        <input type="text" name="title" class="form-control" disabled id="titleInput"
                            value="<?= $project->title ?>">
                    </div>

                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan</label>
                        <input type="text" disabled name="job" class="form-control" id="jobInput"
                            value="<?= $project->job ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" aria-label="Default select example" name="category" disabled>
                            <option disabled <?= empty($project->category) ? 'selected' : '' ?>>
                                Pilih kategori
                            </option>
                            <option value="programming" <?= ($project->category == 'programming') ? 'selected' : '' ?>>
                                Programming
                            </option>
                            <option value="multimedia" <?= ($project->category == 'multimedia') ? 'selected' : '' ?>>
                                Multimedia</option>
                            <option value="prestasi" <?= ($project->category == 'prestasi') ? 'selected' : '' ?>>
                                Prestasi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea disabled name="description" id="description" class="form-control"
                            rows="5"><?= $project->description ?></textarea>
                    </div>

                    <div class="mb-3">
                        <img class="w-25" src="../../../storages/project/<?= $project->image ?>" alt="">
                    </div>

                    <!-- <button type="submit" class="btn btn-success" name="tombol">Simpan</button> -->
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