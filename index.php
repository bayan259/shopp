<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shop online</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <center>
        <div class="main">
            <form action="insert.php"method="post" enctype="multipart/form-data" >
                <h2>متجر تسويقي اونلاين</h2>
                <img src="https://png.pngtree.com/png-clipart/20230922/original/pngtree-online-shop-logo-images-company-web-online-vector-png-image_12524486.png" alt="logo"width="200"
                 
                <br><br>
                 <input type="text" name='name'> 
                 <br>
                 <input type="text" name='price'> 
                 <br><br>
                 <input type="file" id="file" name="image" style="display:none;">
                 <label for="file">اختيار صورة المنتج</label>
                 <button name='upload'>رفع المنتج</button>
                 <br> <br>
                 <a href="products.php">عرض كل المنتجات</a>
                 <p>Developer By Bayan </P>
            </form>

        </div>
</center>
    
</body>
</html>