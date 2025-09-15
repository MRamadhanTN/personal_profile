<?php
    include '../config/connection.php';
    include '../config/escapeString.php';
    include 'partials/header.php';
?>

<body class="index-page">

    <header id="header" class="header dark-background d-flex flex-column justify-content-center">
        <i class="header-toggle d-xl-none bi bi-list"></i>

        <!-- Sidebar -->
        <?php include 'partials/sidebar.php';?>

    </header>

    <main class="main">

        <!-- Home Section -->
        <?php include 'sections/home.php';?>

        <!-- About Section -->
        <?php include 'sections/about.php';?>

        <!-- Blog Section -->
        <?php include 'sections/blog.php';?>

        <!-- Skills Section -->
        <?php include 'sections/skill.php';?>

        <!-- Resume Section -->
        <?php include 'sections/resume.php';?>

        <!-- Project Section -->
        <?php include 'sections/project.php';?>

        <!-- Services Section -->
        <?php include 'sections/service.php';?>

        <!-- Contact Section -->
        <?php include 'sections/contact.php';?>

        <!-- Footer -->
        <?php include 'partials/footer.php';?>
    </main>

    <!-- Script -->
    <?php include 'partials/script.php';?>
</body>

</html>