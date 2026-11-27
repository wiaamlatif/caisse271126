<?php

$somCategory = [];
$listPrice = [];
$somQuantity = [];
$somProduct = [];

require_once './include/database.php';

$idZ = 1;

$sql = "SELECT
            lignes_ticket.id_ligne_ticket,
            lignes_ticket.id_product,
            lignes_ticket.quantity,
            lignes_ticket.id_z,           
            categories.id_category,
            categories.name_category,                        
            products.name_product,
            products.price                                              
        FROM
            lignes_ticket
        INNER JOIN tickets ON tickets.id_ticket = lignes_ticket.id_ticket
        INNER JOIN etat_z  ON      etat_z.id_z  = tickets.id_z
        INNER JOIN products ON lignes_ticket.id_product = products.id_product
        INNER JOIN categories ON categories.id_category = products.id_category
        WHERE
            lignes_ticket.id_z =  $idZ 
        ORDER BY
            categories.id_category,
            lignes_ticket.id_product;";

$result = mysqli_query($conn, $sql);

$items = mysqli_fetch_all($result, MYSQLI_ASSOC);

//=======================================================
//=======================================================


//Extraire les categories
$listCategory = [];
foreach ($items as $item) {

    $idCategory = $item['id_category'];
    $listCategory[$idCategory] = $item['name_category'];
}


//somCategory
foreach ($listCategory as $category) { //1

    $somCategory[$category] = 0;
    foreach ($items as $item) { //2

        $nameCategory = $item['name_category'];
        if ($nameCategory == $category) {

            $quantity = $item['quantity'];
            $price = $item['price'];
            $totalItem = $quantity * $price;

            $somCategory[$category] += $totalItem;
        }
    } //2   
} //1


$totalCategories = 0;
foreach ($listCategory as $category) { //1

    $totalCategories += $somCategory[$category];
}


$categoriesList = [];
foreach ($listCategory as $category) { //1

    $element = [
        'nameCategory'    => $category,
        'totalCategory'   => $somCategory[$category],
        'totalCategories' => $totalCategories
    ];

    array_push($categoriesList, $element);
} //1

//=======================================================
//=================( Vente Products )============
//=======================================================

//Extraire les produits
$listProducts = [];
foreach ($items as $item) {

    $idProduct = $item['id_product'];
    $listProducts[$idProduct] = [$item['name_category'], $item['name_product']];
}


//somProduct, somQuantity, price,   
foreach ($listProducts as $product) { //1

    $somProduct[$product[1]] = 0;
    $somQuantity[$product[1]] = 0;
    foreach ($items as $item) { //2

        $nameProduct = $item['name_product'];
        if ($nameProduct == $product[1]) {

            $listPrice[$product[1]] = $item['price'];

            $somQuantity[$product[1]] += $item['quantity'];

            $totalItem = $item['price'] * $item['quantity'];

            $somProduct[$product[1]] += $totalItem;

            //   echo $item['name_product']."...".$item['quantity']."....".$item['total_ligne']."<br>";
        } //if     
    } //2  
    // echo  $product."...".$price[$product]
    //               ."...".$somQuantity[$product]
    //               ."...".$somProduct[$product]."<br>";              
} //1

$productsList = [];
foreach ($listProducts as $product) {

    $product = [
        'totalCategories' => $totalCategories,
        'nameCategory' => $product[0],
        'somCategory' => $somCategory[$product[0]],
        'nameProduct' => $product[1],
        'price' => $listPrice[$product[1]],
        'quantity' => $somQuantity[$product[1]],
        'totalItem' => $somProduct[$product[1]]
    ];

    array_push($productsList, $product);
}


$nameCategory = "";
foreach ($productsList as $product) {

    if ($product['nameCategory'] != $nameCategory) {

        echo $product['nameCategory'] . "</br>";
        echo str_repeat("-", strlen($product['nameCategory']) + 3) . "</br>";
    }

    $name     = $product['nameProduct'];
    $quantity = $product['quantity'];
    $price = $product['price'];
    $totalItem = $product['totalItem'];

    $nameCategory = $product['nameCategory'];

    echo sprintf('%-28s %2sx%5.2f %7.2f', $name, $quantity, $price, $totalItem) . "</br>";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>
<?php

/*
//sprintf('%-28s %2sx%5.2f %7.2f', $name, $quantity, $price, $totalItem)

// $name = $product['nameProduct'];
// $quantity = $product['quantity'];
// $price = $product['price'];
// $totalItem = $product['totalItem'];

echo "<pre>";
var_dump($product);
echo "</pre>";

    $name     = $product['nameProduct'];
    $quantity = $product['quantity'];
    $price = $product['price'];
    $totalItem = $product['totalItem'];

    echo sprintf('%-28s %2sx%5.2f %7.2f', $name, $quantity, $price, $totalItem);


*/

?>