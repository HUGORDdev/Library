<?php
require 'database.php'; 
$titreError = $descriptionError = $priceError = $categoryError = $imageError = $titre = $description = $price = $category = $image = "";

    if(!empty($_POST))
    {
    $titre           =   checkInput($_POST['titre']);
    $titre           =   checkInput($_POST['titre']);
    $description    =   checkInput($_POST['description']);
    $price          =   checkInput($_POST['price']);
    $category       =   checkInput($_POST['category']);
    $image          =   checkInput($_FILES['image']['name']);
    $imagePath      =   '../images/'.basename($image);
    $imageExtension =   pathinfo($imagePath,PATHINFO_EXTENSION);
    $isSuccess      =   true;
    $isUploadSucces =  false;
        
    if(empty($titre))
    {
        $titreError = 'Ce champ ne peut pas être vide';
        $isSuccess = false ;
    }
    if(empty($description))
    {
        $descriptionError = 'Ce  champ ne peut pas être vide';
        $isSuccess = false ;
    }
    if(empty($price))
    {
        $priceError = 'Ce  champ ne peut pas être vide';
        $isSuccess = false ;
    }
        if(empty($category))
    {
        $categoryError = 'Ce  champ ne peut pas être vide';
        $isSuccess = false ;
    }
    if(empty($image))
    {
        $imageError = 'Ce  champ ne peut pas être vide';
        $isSuccess = false ;
    }else
    {
        $isUploadSucces = true;
        if($imageExtension != "jpg" &&$imageExtension != "jpeg" && $imageExtension != "png" && $imageExtension != "gif" )
        {
            $imageError = " les fichiers autorises sont: .jpg .jpeg .png .gif";
            $isUploadSucces = false;
        }
        if(file_exists($imagePath))
        {
            $imageError = " le fichier existe déja";
            $isUploadSucces = false;    
        }
        if($_FILES["image"]["size"] > 500000)
        {
            $imageError = " le fichier ne doit pas depasser les 500kb";
            $isUploadSucces = false;    
        }
        if($isUploadSucces)
        {
            if(!move_uploaded_file($_FILES["image"]['tmp_name'],$imagePath))
            {
                $imageError = " il y a eu une erreur lors de l'upload";
                $isUploadSucces = false;
            }
            
        }
    }
    if( $isSuccess && $isUploadSucces)
    {
        $db = Database::connect();
        $statement = $db->prepare("INSERT INTO items (name,description,price,category,image)values(?,?,?,?,?)");
        $statement->execute(array($titre,$description,$price,$category,$image));
        Database::disconnect();
        header("location: index.php");
    }
        
        
    }


    function checkInput($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
?>

<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width= device-width, initial-scale=1.0">
        <script src="../js/jQuery.min.js" ></script>
        <script src="/js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="../css/bootstrap.min.css" >
        <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
        <link rel="stylesheet" href="../css/style.css" >
        <link rel="http://fonts.googleapis.com/css?family=Holtwood+One+Sc" rel="stylesheet" type="text/css" >
        <title>burger code</title>
    </head>
    <body>
        <h1 class="text-logo"><span class="glyphicon glyphicon-cutlery" ></span> burger code 
            <span class="glyphicon glyphicon-cutlery" ></span>
        </h1>
        <div class="container admin" style="background: #fff;" >
            <div class="row">
               
                    <h1><strong>Ajouter un item </strong></h1>
                   <br>
                   <form class="form" role="form" action="insert.php" method="post" enctype="multipart/form-data" >
                    <div class="form-group">
                        <label for="name" >Titre:</label>
                        <input type="text" class="form-control" id="name" name="Titre" placeholder="titre du livre" value=" <?php echo $titre; ?> " >
                        <span class="help-inline"> <?php echo $titreError; ?></span>
                            
                    </div>
                    <div class="form-group">
                        <label for="name" >auteur:</label>
                        <input type="text" class="form-control" id="name" name="auteur" placeholder="auteurlivre" value=" <?php echo $titre; ?> " >
                        <span class="help-inline"> <?php echo $titreError; ?></span>
                            
                    </div>
                    <div class="form-group">
                        <label for="description" >Description:</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Description" value=" <?php echo $description; ?> " >
                        <span class="help-inline"> <?php echo $descriptionError; ?></span>

                    </div>
                    <div class="form-group">
                        <label for="price" >Prix: (en $)</label>
                        <input type="number" step="0.01"  class="form-control" id="price" name="price" placeholder="price" value=" <?php echo $price; ?> " >
                        <span class="help-inline"> <?php echo $priceError; ?></span>
                       </div>
                     <div class="form-group">
                         <label for="category" >Catégorie: </label>
                        <select class="form-control" id="category" name="category" >
                            <?php
                            $db = Database::connect();
                            foreach($db->query('SELECT* FROM categories')as $row)
                            {
                                echo '<option value="'.$row['id'].'">'.$row['name'].'<option>';    
                            }
                            Database::disconnect();
                            ?>
                        </select>
                        <span class="help-inline"> <?php echo $categoryError ;?></span>
                    </div>
                    <div class="form-group">
                           <label for="image" >Selectionner une image:</label>
                        <input type="file" id="image" name="image">
                        <span class="help-inline"> <?php echo $imageError; ?> </span>
                    </div>
                   
                   <div class="form-actions">
                       <button type="submit" class="btn btn-success" ><span class="glyphicon glyphicon-pencil"> Ajouter</span></button>
                        <a class="btn btn-primary" href="index.php"> <span class="glyphicon glyphicon-arrow-left"> Retour</span> </a>
                   </div>
                </form>
                </div>          
        </div>
    </body>
</html>