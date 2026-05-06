<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie de Photos</title>
    <style>
        .hidden { display: none; }
        
        /* كلاس التكبير عند الضغط */
        .wid {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80% !important;
            height: auto !important;
            z-index: 1000;
            box-shadow: 0 0 50px rgba(0,0,0,0.8);
            cursor: zoom-out;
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
            cursor: zoom-in;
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
    <button onclick="ajouter()">Ajouter une photo</button>
    
    <div id="divv" class="hidden">
        <h1>Ajouter une photo :</h1>
        <form action="#" method="post" enctype="multipart/form-data">
            <label for="img">Photo : </label>
            <input type="file" name="img" id="img" required> <br><br> 
            <label for="alt">Description :</label>
            <input type="text" required name="alt"> 
            <button type="submit">Enregistrer</button>
        </form>
    </div>

    <hr>

    <?php 
    // الجزء المسؤول عن حفظ الصورة
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_FILES["img"]) && !empty($_POST["alt"])){
            $desc = htmlspecialchars($_POST["alt"]); // حماية من XSS
            $img = $_FILES["img"];

            if($img["error"] == 0){
                $types = ["image/jpeg" => ".jpg", "image/png" => ".png"];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($img["tmp_name"]);

                if(array_key_exists($mime, $types)){
                    if(!is_dir("images")) mkdir("images");
                    
                    $nomImage = uniqid() . $types[$mime]; 
                    $dest = "images/" . $nomImage;
                    
                    if(move_uploaded_file($img["tmp_name"], $dest)){
                        // تخزين المسار والوصف
                        file_put_contents("galerie.txt", $dest . "," . $desc . PHP_EOL, FILE_APPEND);
                        // إعادة توجيه لتجنب إعادة الإرسال عند التحديث (Refresh)
                        header("Location: " . $_SERVER['PHP_SELF']);
                        exit();
                    }
                }
            }
        }
    }

    // الجزء المسؤول عن عرض الصور
    if(is_file("galerie.txt")){
        $contenu = trim(file_get_contents("galerie.txt"));
        if(!empty($contenu)){
            $lines = explode(PHP_EOL, $contenu);
            echo "<div class='image-grid'>";
            foreach ($lines as $line) {
                $data = explode(",", $line);
                if(count($data) == 2){
                    echo "<div class='image-item'>
                            <img src='$data[0]' alt='$data[1]' title='$data[1]'>
                          </div>";
                }
            }
            echo "</div>";
        }
    }
    ?>

    <script>
        let d = document.getElementById("divv"); 
        function ajouter(){
            d.classList.toggle("hidden");
        }

        // تحسين الـ JavaScript ليعمل مع الصور التي تمت إضافتها ديناميكياً
        document.addEventListener('click', function (e) {
            if (e.target.tagName === 'IMG' && e.target.closest('.image-item')) {
                e.target.classList.toggle("wid");
            }
        });
    </script>
</body>
</html>