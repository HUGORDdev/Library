<?php
    require 'database.php';
    
    if(!empty($_GET['id']))
    {
        $id= checkInput($_GET['id']);    
    }
       
    $db = Database::connect();
    $statement = $db->prepare("SELECT items.id, items.name, items.description, items.price,items.image, categories.name AS category FROM items LEFT JOIN categories ON items.category = categories.id WHERE items.id = ?");
    
    $statement->execute(array($id));
    $item = $statement->fetch();
    Database::disconnect();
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
        <h1 class="text-logo">burger code 
        </h1>
        <div class="container admin" style="background: #fff;" >
            <div class="row">
               <div class="col-sm-6" >
                    <h1><strong>Voir un Item</strong></h1>
                   <br>
                   <form>
                    <div class="form-group">
                           <label>Nom:</label><?php echo ' '.$item['name']; ?>
                    </div>
                    <div class="form-group">
                           <label>Description:</label><?php echo ' '.$item['description']; ?>
                    </div>
                    <div class="form-group">
                           <label>Prix:</label><?php echo ' '. number_format((float)$item['price'],2,'.','').'$'; ?>
                    </div>
                    <div class="form-group">
                           <label>Catégorie:</label><?php echo ' '.$item['category']; ?>
                    </div>
                    <div class="form-group">
                           <label>Image:</label><?php echo ' '.$item['image']; ?>
                    </div>
                   </form>
                   <div class="form-actions">
                        <a class="btn btn-primary" href="index.php"> <span class="glyphicon glyphicon-arrow-left"> Retour</span> </a>
                   </div>
                </div> 
                
                <div class="col-sm-6 site">
                    <div class="thumbnail">
                        <img src="<?php echo '../images/'.$item['image']; ?>" alt="...">
                        <div class="price"> <?php echo number_format((float)$item['price'],2,'.','').'$' ;  ?> </div>
                            <div class="caption">
                                <h4><?php echo $item['name']; ?></h4>
                                <P> <?php echo $item['description'];  ?> </P>
                                <a href="#" class="btn btn-order" role="button"> <span class="glyphicon glyphicon-shopping-cart" ></span> commander</a>
                                </div>
                            </div>
                        </div>
                
                
            </div>
        </div>
    </body>
</html>