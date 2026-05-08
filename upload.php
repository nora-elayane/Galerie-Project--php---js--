<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .hidden{
            display: none ;
        }
        .wid{
    width: 500px;
}
    </style>
</head>
<body>
    <button onclick="ajouter()">Ajouter</button>
    <div id="divv" class="hidden">
    <h1>Ajouter une photo :</h1>
    <form action="#" method="post" enctype="multipart/form-data" >
        <label for="photo">Photo : </label>
        <input type="file" name="img" id="img" required>  <br>  <br> 
        <label for="alt">Description :</label>
        <input type="text" required name="alt"> 
        <button type="submit">Ajouter</button>
    </form>
    </div>
    <?php
if($_SERVER["REQUEST_METHOD"]== "POST"){
    if(isset($_POST["alt"])){
        $desc = $_POST["alt"] ; 
        $img = $_FILES["img"] ;
        if($img["error"] != 0){
            header("location:erreur.php?msg=erreur upload");
            exit();
        }
        $types = ["image/jpeg" => ".jpeg", "image/png" => ".png"] ;
        $finfo = new finfo(FILEINFO_MIME_TYPE) ;
        $mime = $finfo->file($img["tmp_name"]);
        if(!array_key_exists($mime , $types)){
            header("location:erreur.php?msg=erreur extention");
            exit();
        }
        $nomImage = uniqid() . $types[$mime] ; 
        if(!is_dir("images")){
            mkdir("images") ;
        }
        $dest = "images/". $nomImage ;
        move_uploaded_file($img["tmp_name"] , $dest) ;
        file_put_contents("galerie.txt" , $dest . "," . $desc . "\n" , FILE_APPEND ) ;

    }
}
?>
<?php 
if(is_file("galerie.txt")){
    $contenu = file("galerie.txt" , FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
    echo "<div >" ;
    foreach ($contenu as  $value) {
       $l = explode("," , $value) ;
       $image = "<img name='image' width='150px' src='$l[0]'>" ;
       echo "<div >
        $image 
    </div> ";
       
    }
echo "</div> ";
}
?>
    <script>
        let d = document.getElementById("divv") ; 
        function ajouter(){
            d.classList.toggle("hidden") ;
        }
        let imgs = document.querySelectorAll("[name='image']") ; 
        for(img of imgs){
            img.addEventListener("click" , function(event){event.target.classList.toggle("wid")})
        }
    </script>
</body>
</html>

