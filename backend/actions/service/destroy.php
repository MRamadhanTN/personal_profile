<?php
    include '../../app.php';
    include './show.php';
    
    $storages = "../../storages/service/";
    
    // hapus gambar lama jika ada
    if(!empty($service->icon) && file_exists($storages . $service->icon)){
        unlink(($storages . $service->icon));
    }

    // hapus data
    $qDelete = "DELETE FROM services WHERE id = '$service->id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    // Cek apakah data berhasil dihapus atau tidak
    if($result){
        echo " 
      <script>    
         alert('Data berhasil dihapus');
         window.location.href='../../pages/service/index.php';
     </script>
         ";
     }else{
     echo "
      <script>    
         alert('Data gagal dihapus');
         window.location.href='../../pages/service/index.php';
      </script>
  ";
     }
    
?>