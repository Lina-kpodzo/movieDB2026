<?php require("header.php"); ?>
<?php require("fonctions.php"); ?>

<?php
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $genres = filmParGenre($id);
}
?>

<?php  $filmParGenre = filmParGenre($id); ?>

<div class="album py-5 bg-body-tertiary">
  <div class="container">
       <h4>Films par genre</h4>
     <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
     <?php foreach($filmParGenre as $movie) : ?>  
        <div class="d-flex align-items-stretchl">
          <div class="card shadow-sm ">
            <img src="<?php echo 'https://image.tmdb.org/t/p/w780/'.$movie['poster_path']; ?>" >
            <div class="card-body lh-sm d-flex flex-column">
              <p class=" lh-sm">
                <strong><?php echo $movie['title']; ?></strong>
              </p>
             <a href="details.php?id=<?= $detail['id']?>" class="btn btn-primary mt-auto">View</a>
            </div>
          </div>
        </div>
     <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require("footer.php"); ?>