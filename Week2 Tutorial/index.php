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
        // Exercise - 1:
        echo "<h1>"."Exercise-1:"."</h1>";
    	$categories = ["Laptops", "Phones", "Accessories", "Audio"];
    	echo "<ul>";
    	   foreach ($categories as $item) {
    		  echo "<li>".$item."</li>";
    	   }
        echo "</ul>";
    ?>

    <?php
        // Exercise - 2:
        echo "<h1>"."Exercise-2:"."</h1>";
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];
        echo "The name of the product is $product[name]. ";
        echo "Its price is $product[price]. ";
        echo "The available stock of product: $product[stock].";
    ?>

    <?php
        // Exercise - 3:
        echo "<h1>"."Exercise- 3 & 4:"."</h1>";
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"Adapter", "category"=>"Accessories", "price"=>650, "stock"=>10],
            ["id"=>104, "name"=>"Keyboard", "category"=>"Accessories", "price"=>1250, "stock"=>5],
            ["id"=>105, "name"=>"Headphone", "category"=>"Accessories", "price"=>750, "stock"=>8]
        ];

        // Exercise - 4:
        echo "<ul>";
            foreach($products as $product){
                echo "<li>The name of product is $product[name] which is of $product[category] category
                . Its price is $product[price] and available stock is $product[stock].</li>";
            }
        echo "</ul>";
    ?>

    <?php
        // Exercise - 5:
        echo "<h1>"."Exercise-5:"."</h1>";
       $expensive_products = array_filter($products , fn($product) => $product["price"] > 500);
       echo "<ul>";
            foreach($expensive_products as $product){
                echo "<li>The name of product is $product[name] which is of $product[category] category
                . Its price is $product[price] and available stock is $product[stock].</li>";
            }
        echo "</ul>";
    ?>

    <?php
        // Exercise - 6:
        echo "<h1>"."Exercise-6:"."</h1>";
       $min_products = array_filter($products , fn($product) => $product["stock"] < 10);
       echo "<ul>";
            foreach($min_products as $product){
                echo "<li>The name of product is $product[name] and the available stock is $product[stock].</li>";
            }
        echo "</ul>";
    ?>

    <?php
        // Exercise - 7:
        echo "<h1>"."Exercise-7:"."</h1>";
        $products_names = array_map(fn($product) => $product["name"], $products);
        echo "<ul>";
            foreach($products_names as $product){
                echo "<li>The name of product is $product. </li>";
            }
        echo "</ul>";

    ?>

    <?php
        // Exercise - 8:
        echo "<h1>"."Exercise-8:"."</h1>";
        $products_display_strings = array_map(fn($product) => $product["name"]."-".$product["price"] , $products);
        echo "<ul>";
            foreach($products_display_strings as $product){
                echo "<li>Product: $product. </li>";
            }
        echo "</ul>";
    ?>

    <?php
        // Exercise - 9:
        echo "<h1>"."Exercise-9:"."</h1>";
        $totalPrice = array_reduce($products , fn($totalValue,$product) => $product["price"] * $product["stock"] ,0);
        echo "The total value of stock is $totalPrice.";
    ?>

    <?php
        // Exercise - 10:
        echo "<h1>"."Exercise-10:"."</h1>";
        $value_product = array_reduce($products , fn($count,$product) => ($product["price"] * $product["stock"]) > 0 ?$count +1 : $count, 0);
        echo "The total number of product whose stock value is greater than 0 is $value_product.";
    ?>

     <?php
        // Exercise - 11:
        echo "<h1>"."Exercise-11:"."</h1>";
        $reversed_array = array_reverse($products);
        echo "In reversed array:";
        echo "<ul>";
            foreach($reversed_array as $product){
                echo "<li>The name of product is $product[name] which is of $product[category] category
                . Its price is $product[price] and available stock is $product[stock].</li>";
            }
        echo "</ul>";
        echo "In original array:";
        echo "<ul>";
            foreach($products as $product){
                echo "<li>The name of product is $product[name] which is of $product[category] category
                . Its price is $product[price] and available stock is $product[stock].</li>";
            }
        echo "</ul>";
    ?>

    <?php
        // Exercise - 12:
        echo "<h1>"."Exercise - 12:"."</h1>";
        $products_display_strings = array_map(fn($product) => $product["name"]."-".$product["price"] , $products);
        echo "<ul>";
            foreach($products_display_strings as $product){
                echo "<li>Product: $product. </li>";
            }
        echo "</ul>";
    ?>

</body>
</html>

