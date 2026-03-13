<?php require("header.php"); ?>
<?php require("fonctions.php"); ?>
<?php
if ( isset($_GET['id']) AND !empty($_GET['id'])){ 
    $id = $_GET['id'];
    $genres = filmParGenre($id); 
}
$url = "https://api.themoviedb.org/3/discover/movie?api_key=$key&language=fr-FR&with_genres=16";
$response = getProxy($url);
$response = file_get_contents("https://api.themoviedb.org/3/discover/movie?api_key=$key&language=fr-FR&with_genres=16");
$result = json_decode($response, true);
echo"<pre>";
print_r($result['results']);
echo"</pre>";
?>
<?php require("footer.php"); ?>