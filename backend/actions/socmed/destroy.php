<?php
    include '../../app.php';
    include './show.php';
    
    $storages = "../../storages/socmed/";
    
    // hapus gambar lama jika ada
    if(!empty($socmed->icon) && file_exists($storages . $socmed->icon)){
        unlink(($storages . $socmed->icon));
    }

    // hapus data
    $qDelete = "DELETE FROM socmeds WHERE id = '$socmed->id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    // Cek apakah data berhasil dihapus atau tidak
    if($result){
        echo " 
      <script>    
         alert('Data berhasil dihapus');
         window.location.href='../../pages/socmed/index.php';
     </script>
         ";
     }else{
     echo "
      <script>    
         alert('Data gagal dihapus');
         window.location.href='../../pages/socmed/index.php';
      </script>
  ";
     }
    
?>