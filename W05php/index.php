<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>สวัสดีชาวโลก</h1>
    <p>นี่คือหน้าเว็บตัวอย่างการใช้ภาษา PHP</p>
    <?php
        echo "<p>วันนี้วันที่: ". date("d/m/y") . "</p>";
        $productsName = "เสื้อยืด";
        $productsPrice = 350;
        echo "<p>ชื่อสินค้า: $productsName</p>";
        echo "<p>ราคาสินค้า: $productsPrice บาท</p>";

        $name = "John";
        $age = 30;
        echo "<p>ชื่อ: $name</p>";

        $value = 100;
        var_dump($value);
        echo "<br>";
        $value = 99.99;
        var_dump($value);
        echo "<br>";
        $value = "PHP";
        var_dump($value);
        echo "<br>";
        echo gettype($value);
        echo "<br>";

        var_dump(5 == '5');
        echo "<br>";
        var_dump(5 === '5');

        $products = ["เสื้อยืด", "กางเกง", "รองเท้า"];

        $products[] = "เสื้อเชิ้ต";
        $products[1] = "หมวก";

        echo "<pre>";
        print_r($products);
        echo "</pre>";

        showTitle("Product Management");
        echo showTitle2("User Management");

        function showTitle($title) 
        {
            echo "<h2>$title</h2>";
        }
        function showTitle2($title) 
        {
            return "<h2>$title</h2>";
        }

        echo "<hr>";
        echo "<p>อุณหภูมิในหน่วยเซลเซียส: 37</p>";
        echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: " . calciusToFahrenheit(37) . "</p>";
        echo "<hr>";
        echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: 0</p>";
        echo "<p>อุณหภูมิในหน่วยเซลเซียส: " . fahrenheitToCelsius(0) . "</p>";
        






        function calciusToFahrenheit($celsius) 
        {
            $fahrenheit = ($celsius * 9/5) + 32;
            return $fahrenheit;
        }
        function fahrenheitToCelsius($fahrenheit) 
        {
            $celsius = ($fahrenheit - 32) * 5/9;
            return $celsius;
        }

    ?>
</body>
</html>