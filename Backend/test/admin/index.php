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
        <h1 class="text-logo"> DIgital library 
            
        </h1>
        <div class="container admin" style="background: #fff;" >
            <div class="row">
                <h1> <strong>Liste des items </strong><a href="insert.php" class="btn btn-success btn-lg" ><span class="glyphicon glyphicon-plus" ></span>  Ajouter</a></h1>
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Prix</th>
                            <th>Catégorie</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        require 'database.php';
                        $db= Database::connect();
                        $statement = $db->query('SELECT items.id, items.name, items.description, items.price, categories.name AS category
                        FROM items LEFT JOIN categories ON items.category = categories.id ORDER BY items.id DESC');
                        while($item = $statement->fetch())
                        {
                            echo '<tr>'; 
                            echo '<td>' . $item['name']. '</td>';
                            echo '<td>' . $item['description']. '</td>';
                            echo '<td>' . number_format((float)$item['price'],2,'.',''). '</td>';
                            echo '<td>' . $item['category']. '</td>';
                            echo '<td width="300">';
                            echo ' <a class="btn btn-default" href="vues.php?id='.$item['id'].'"><span class="glyphicon glyphicon-eye-open" ></span> Voir</a>';
                            echo ' ';
                            echo ' <a class="btn btn-primary" href="update.php?id='.$item['id'].'"><span class="glyphicon glyphicon-pencil" ></span> Modifier</a>';
                            echo ' ';
                            echo  '<a class="btn btn-danger" href="delete.php?id='.$item['id'].'"><span class="glyphicon glyphicon-remove" ></span> Supprimer</a>';
                            echo ' ';
                            echo '</td>'; 
                            echo '</tr>';  
                        }
                        Database::disconnect();
                        
                        ?>
                    </tbody>
                </table>
                
                
            </div>
        </div>
    </body>
</html>