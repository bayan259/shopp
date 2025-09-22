<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>products</title>
   
    <style>
        h3{
            font-weight:bold;
        }
        .card{
            float:right;
            margin-top:20px;
            margin-left:10px;
            margin-right:10px;
        }
        .card img{
            width: 60%;
            height:120px;
        }
        main{

            width: 60%;
        }
        #aa{
            margin-left: 70px;
            text-decoration:none;
            color:black;
        }
    </style>
</head>
<body>
   
        <a id="aa"class"navbar-brand" href="card.php"> عربتي</a>
    <center>
        <h1 style= font-size:35px; >جميع المنتجات المتوفرة  </h1>
    </center>
    <?php
    
    include('config.php');
    
    $result=mysqli_query($con,"SELECT* FROM prodd");
    while($row= mysqli_fetch_array($result)){
        echo"
        <center>
         <main>
 <div class='card' style='width: 15rem;'>
  <img src='$row[image]'class='card-img-top'>
  <div class='card-body'>
    <h5 class='card-title'>$row[name]</h5>
    <p class='card-text'>$row[price] </p>
    
     <a href='val.php? id=$row[id]' class='btn btn-success'>    اضافة المنتج للعربة </a>
  </div>
</div>
   </main>
    
        <center>
         ";
    }
    ?>
    
  
    
</body>
</html>