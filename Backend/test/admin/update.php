<?php
require 'database.php'; 
if(!empty($_GET['id']))
{
    $id = checkInput($_GET['id']);
}

$nameError = $descriptionError = $priceError = $categoryError = $imageError = $name = $description = $price = $category = $image = "";

    if(!empty($_POST))
    {
    $name           =   checkInput($_POST['name']);
    $description    =   checkInput($_POST['description']);
    $price          =   checkInput($_POST['price']);
    $category       =   checkInput($_POST['category']);
    $image          =   checkInput($_FILES['image']['name']);
    $imagePath      =   '../images/' .basename($image);
    $imageExtension =   pathinfo($imagePath, PATHINFO_EXTENSION);
    $isSuccess      =   true;
    $isUploadSucces =  false;
        
    if(empty($name))
    {
        $nameError = 'Ce champ ne peut pas être vide';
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
        $isImageUpdated =false;
    }else
    {
        $isImageUpdated = true;
        $isUploadSucces = true;
        if($imageExtension != "jpg" && $imageExtension != "jpeg" && $imageExtension != "png" && $imageExtension != "gif" )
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
    if(($isSuccess && $isImageUpdated && $isUploadSucces)||($isSuccess && $isImageUpdated))
    {
        $db = Database::connect();
        if($isImageUpdated)
        {
        $statement = $db->prepare("UPDATE items set name = ? ,description = ?, price = ?,category = ?,image = ? where id = ?");
        $statement->execute(array($name,$description,$price,$category,$image,$id));
        }else
        {
        $statement = $db->prepare("UPDATE items set name = ? ,description = ?, price = ?,category = ? where id = ?");
        $statement->execute(array($name,$description,$price,$category,$id));
        }
        
        Database::disconnect();
        header("location: index.php");
    }
    else if($isImageUpdated && !isUploadSuccess)
    {
         $db = Database::connect();
         $statement = $db->prepare("SELECT image FROM items where id = ?");
         $statement->execute(array($id));
         $item = $statement->fetch();
         $image = $item['image'];
         Database::disconnect();
    }
        
        
    }
    else

    {
        $db = Database::connect();
        $statement = $db->prepare("SELECT* FROM items WHERE id = ?");
        $statement->execute(array($id));
        $item =$statement->fetch();
        $name           = $item['name'];
        $description    = $item['description'];
        $price          = $item['price'];
        $category       = $item['category'];
        $image          =$item['image'];
        Database::disconnect();   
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
                <div class="col-sm-6">           
                    <h1><strong>Modifier un item </strong></h1>
                   <br>
                   <form class="form" role="form" action="<?php echo 'update.php?id='.$id; ?>" method="post" enctype="multipart/form-data" >
                    <div class="form-group">
                        <label for="name" >Nom:</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Nom" value=" <?php echo $name; ?> " >
                        <span class="help-inline"> <?php echo $nameError; ?></span>
                            
                    </div>
                    <div class="form-group">
                        <label for="description" >Description:</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Description" value=" <?php echo $description; ?> " >
                        <span class="help-inline"> <?php echo $descriptionError; ?></span>

                    </div>
                    <div class="form-group">
                        <label for="price" >Prix: (en $)</label>
                        <input type="number" step="0.01"  class="form-control" id="price" name="price" placeholder="price" value="<?php echo $price; ?>" >
                        <span class="help-inline"> <?php echo $priceError; ?></span>
                       </div>
                     <div class="form-group">
                         <label for="category" >Catégorie: </label>
                        <select class="form-control" id="category" name="category" >
                            <?php
                            $db = Database::connect();
                            foreach($db->query('SELECT* FROM categories')as $row)
                            {
                                if($row['id'] == $category)
                                    echo '<option value="'.$row['id'].'">'.$row['name'].'<option>';       
                                else
                                    echo '<option value="'.$row['id'].'">'.$row['name'].'<option>';    
                            }
                            Database::disconnect();
                            ?>
                        </select>
                        <span class="help-inline"> <?php echo $categoryError ;?></span>
                    </div>
                    <div class="form-group">
                        <label>Image:</label>
                        <p><?php echo $image; ?></p>
                           <label for="image" >Selectionner une image:</label>
                        <input type="file" id="image" name="image">
                        <span class="help-inline"> <?php echo $imageError; ?> </span>
                    </div>
                   
                   <div class="form-actions">
                       <button type="submit" class="btn btn-success" ><span class="glyphicon glyphicon-pencil"> Modifier</span></button>
                        <a class="btn btn-primary" href="index.php"> <span class="glyphicon glyphicon-arrow-left"> Retour</span> </a>
                   </div>
                </form>
                </div>
                
                <div class="col-sm-6 site">
                    <div class="thumbnail">
                        <img src="<?php echo '../images/'.$image; ?>" alt="...">
                        <div class="price"> <?php echo number_format((float)$price,2,'.','').'$' ;  ?> </div>
                            <div class="caption">
                                <h4><?php echo $name; ?></h4>
                                <P> <?php echo $description;  ?> </P>
                                <a href="#" class="btn btn-order" role="button"> <span class="glyphicon glyphicon-shopping-cart" ></span> commander</a>
                                </div>
                            </div>
                        </div>
            </div>
        </div>
    </body>
</html>