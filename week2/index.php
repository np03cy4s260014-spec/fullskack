<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
      $categories = ["Laptops", "Phones", "Accessories", "Audio"];
      foreach($categories as $category){
        echo $category."<br>";
      }

      $product = [
      "name" => "Wireless Mouse",
      "price" => 850,
      "stock" => 12];
      echo"<br>". "Name: " .$product["name"]." Price:".$product["price"]." stock available:" .$product["stock"];
      


    $products = [
       ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
       ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25]
       ["id"=>103, "name"=>"Mouse", "category"=>"Accessories", "price"=>550, "stock"=>19],
       ["id"=>104, "name"=>"keyboard", "category"=>"Accessories", "price"=>450, "stock"=>22],
       ["id"=>105, "name"=>"Cable", "category"=>"Accessories", "price"=>750, "stock"=>28]
     ];
       foreach ($products as $p) {
        echo $p["name"] . " | " . $p["category"] . " | Rs. " . $p["price"] . " | Stock: " . $p["stock"] . "<br>";
    }
       echo "<br> "Exercise 5 (price greater than 500);
       $expensive = array_filter($products, fn($product) {
       return $product["price"] > 500;
       });
       foreach ($expensive as $p) {
        echo $product."<br>;
    }
       
       echo "<br>"Exercise 6 (stock below 10)";
       $lowStock = array_filter($products, function ($p) {
        return $p["stock"] < 10;
        });
       foreach ($lowStock as $p) {
       
        echo $p."<br>";

    }

       $productNames = array_map(function($product) {
      return $product["name"];
      }, $products);


      foreach ($productNames as $name) {
        echo $name."<br>";


      $productDetails = array_map(function($product) {
      return $product["name"] .




      $totalValue = array_reduce($products, function($total, $product) {
      return $total + ($product["price"] * $product["stock"]);
      }, 0);

      echo "Total Stock Value: " . $total;
      
    
    $availableProducts = array_reduce($products, function($count, $product) {
    return $count + ($product["stock"] > 0 ? 1 : 0);
    }, 0);

    echo "Available Products: " . $availableProducts;


    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $product) {
    echo ($product["name"]) . " - " . ($product["price"]) . "<br>";
    }
     

    
    ?>
</body>
</html>

