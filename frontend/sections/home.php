<?php
    $qAbouts = "SELECT * FROM abouts";
    $result = mysqli_query($connect, $qAbouts) or die(mysqli_error($connect));
    $service = "SELECT * FROM services";
    $result_service = mysqli_query($connect, $service) or die(mysqli_error($connect));
    $item =$result->fetch_object();

    $data_items = [];
    // Ambil nama service dari database
    while ($row = mysqli_fetch_assoc($result_service)) {
        $data_items[] = $row['job']; // ambil nama service
    }
?>

<section id="hero" class="hero section">

    <div class="background-elements">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
    </div>

    <div class="hero-content">

        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
                    <div class="hero-text">
                        <h1>Portofolio</h1>
                        <h2><?=$item->name?></h2>
                        <p class="lead">I'm a <span class="typed"
                                data-typed-items="<?= implode(', ', $data_items) ?>"></span>
                        </p>
                        <p class="description"><?=$item->description?></p>

                        <div class="hero-actions">
                            <a href="#project" class="btn btn-primary">Lihat projek</a>
                            <a href="#contact" class="btn btn-outline">Kirim pesan</a>
                        </div>

                        <!-- <div class="social-links">
                            <a href="#"><i class="bi bi-dribbble"></i></a>
                            <a href="#"><i class="bi bi-behance"></i></a>
                            <a href="#"><i class="bi bi-github"></i></a>
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                        </div> -->
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="hero-visual">
                        <div class="profile-container">
                            <div class="profile-background"></div>
                            <img src="../storages/about/<?=$item->image?>" alt="Foto saya" class="profile-image">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>