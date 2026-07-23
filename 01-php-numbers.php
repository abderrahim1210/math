<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Numbers</title>
</head>
<body style="background-color: black;color:white">
    
    <?php
        //PHP Numbers
        //In PHP Language we have a 5 types of numbers :
        //NaN, int, float, infinity, numbers string
        $nbr_1 = 12;
        echo var_dump(($nbr_1)),'<br>';//int(12)
        
        $nbr_2 = 15.50;
        echo var_dump(($nbr_2)),'<br>';//float(15.5)
        
        $nbr_3 = '10';
        echo var_dump(($nbr_3)),'<br>';//string(2) "10" 
        
        //If we need to check at type of a number
        echo is_int($nbr_1),'<br>'; //1 => True
        echo is_float($nbr_2),'<br>'; //1 => True
        //If the number have a different type return empty nothing at page

        //Nan
        $nbr_4 = NAN;
        echo is_nan($nbr_4),'<br>'; //1 => True

        //Transform the type of number to another type
        //int to float
        $nbr_5 = (float)20;
        echo var_dump($nbr_5),'<br>'; //float(20) 
        //float to int
        $nbr_6 = (int)19.12;
        echo var_dump($nbr_6),'<br>'; //int(19)
        
        //int to string
        $nbr_7 = (string)100;
        echo var_dump($nbr_7),'<br>'; //string(3) "100"

        
    ?>
</body>
</html>