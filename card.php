<!DOCTYPE html>
<html lang="en">
<head>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>products</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عربتي | منتجاتي</title>
    <style>
        main{
            width: 40%;
            margin-top:30px;
        }
        table{
            box-shadow: 1px 1px 10px silver;
        }
        thead{
            background-color:#3488BB;
            color:while;
            text-align:center;
        }
        tbody {
            text-align:center;
        }

    </style>
</head>
<body>
    <center>
        <h3>
        حقيبة التسوق
       </h3>
   </center>
   <?php
   include('config.php');
   $result = mysqli_query($con, "SELECT * FROM addcard");
   while($row =mysqli_fetch_array($result)){
    echo "
     <center>
        <main>
            <table class='table'>
                <thead>
                    <tr>
                        <th scope='col'>Product name</th>
                        <th scope='col'>Product price</th>
                        <th scpe='col'>Delete product</th>
                   </tr>
                </thead>
                 <tbody>
                    <tr>
                        <td>$row[name]</td>
                        <td>$row[price]</td>
                        <td> <a href= 'del_card.php? id=$row[id]' class='btn btn-danger'>ازالة</a></td>
                    </tr>
                </tbody>
              </table>
            </main>
        </center>
    "; }
    ?>

    <center>
        <a href="shopp.php"> الرجوع لصفحة المنتجات</a>
   </center>
</body>
</html>