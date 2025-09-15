<?php
    include '../../app.php';
    include './show.php';
    
    $storages = "../../storages/project/";

    // hapus data
    $qDelete = "DELETE FROM projects WHERE id = '$project->id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    // Cek apakah data berhasil dihapus atau tidak
    if($result){
        echo " 
      <script>    
         alert('Data berhasil dihapus');
         window.location.href='../../pages/project/index.php';
     </script>
         ";
     }else{
     echo "
      <script>    
         alert('Data gagal dihapus');
         window.location.href='../../pages/project/index.php';
      </script>
  ";
     }
    
?>