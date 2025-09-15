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
                <h5>Ubah data Project</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../actions/project/show.php';
                ?>
                <form action="../../actions/project/update.php?id=<?= $project->id ?>" method="POST"
                    enctype="multipart/form-data">

                    <div class="mb-3">
                        <label for="titleInput" class="form-label">Judul</label>
                        <input type="text" name="title" class="form-control" id="titleInput"
                            placeholder="Masukan judul..." required value="<?= $project->title ?>">
                    </div>

                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan</label>
                        <input type="text" name="job" class="form-control" id="jobInput"
                            placeholder="Masukan pekerjaan..." required value="<?= $project->job ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" aria-label="Default select example" name="category" required>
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
                        <img class="w-25" src="../../../storages/project/<?= $project->image ?>" alt="">
                        <label for="imageInput" class="form-label">Pilih Gambar</label>
                        <input type="file" name="image" class="form-control" id="imageInput">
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