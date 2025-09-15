<?php
    include '../../app.php';
    include './show.php';
    
    $storages = "../../storages/contact/";

    // hapus data
    $qDelete = "DELETE FROM contacs WHERE id = '$contact->id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    // Cek apakah data berhasil dihapus atau tidak
    if($result){
        echo " 
      <script>    
         alert('Data berhasil dihapus');
         window.location.href='../../pages/contact/index.php';
     </script>
         ";
     }else{
     echo "
      <script>    
         alert('Data gagal dihapus');
         window.location.href='../../pages/contact/index.php';
      </script>
  ";
     }
    
?>