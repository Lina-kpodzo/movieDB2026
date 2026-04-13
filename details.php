<?php
require("header.php"); 
require('fonctions.php'); 

if ( isset($_GET['id']) AND !empty($_GET['id'])){
    $id = $_GET['id'];
    $detail = detailFilm($id); 
 

}

?>

  <div class="container">
       
     <div class="row row-cols-1 row-cols-sm-2 g-4">
     
        <div class="col">
            <img src="<?php echo 'https://image.tmdb.org/t/p/w500/'.$detail['poster_path']; ?>" >
            </div>
             <div class="col">*
              <h2>Test</h2> 
                 <p><?= $detail['overview']; ?></p>         
            </div>
          
             
           
  </div>
 
</div>

<?php require("footer.php"); ?>

