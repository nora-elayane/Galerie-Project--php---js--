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
            width:400px;
        }

        

.image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
    gap: 20px; 
    padding: 20px;
}


.image-item {
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); 
    transition: transform 0.3s ease; 
}

.image-item img {
    width: 100%;
    height: 200px; 
    object-fit: cover; 
    display: block;
}


.image-item:hover {
    transform: translateY(-5px); 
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
        file_put_contents("galerie.txt" , $dest . "," . $desc . "\n" , FILE_APPEND) ;

    }
}
?>
<?php 
if(is_file("galerie.txt")){
    $contenu = file_get_contents("galerie.txt");
    $new = explode("\n" , $contenu);
    echo "<div class='image-grid'>" ;
    foreach ($new as  $value) {
       $l = explode("," , $value) ;
       $image = "<img src='$l[0]'>" ;
       echo "<div class='image-item'>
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
        let imgs = document.querySelectorAll("img") ; 
        for(img of imgs){
            img.addEventListener("click" , function(){img.classList.toggle("wid")})
        }
    </script>
</body>
</html>

