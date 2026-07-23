<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Math</title>
</head>
<body style="background-color:black;color:white;">
    
    <?php
        //In PHP and like some programming languages we have a math property
        //pi() method
        echo 'Pi = '.pi().'<br>'; //Pi = 3.1415926535898
        
        //min() metod return min value inside a brakets
        echo 'The min is : '.min(12,32,6,3,10,4).'<br>'; //The min is : 3 

        //max() method return max value inside a brakets
        echo 'The max is : '.max(23,5,34,9,6,4,12).'<br>'; //The max is : 34

        //abs() method return the number negative to positive
        echo 'The positive number is '.abs(-23).'<br>'; //The positive number is 23
        
        //sqrt() method
        echo 'Sqrt of number is : '.sqrt(4).'<br>'; //Sqrt of number is : 2
        
        //round() method
        echo 'The number is : '.round(4.5).'<br>'; //The number is : 5
        echo 'The number is : '.round(4.4).'<br>'; //The number is : 4
        
        //rand() method by default ]0,1[ selection a random number between 0 and 1
        echo 'The random number is : '.rand().'<br>';//~The random number is : 107924314
        //We can change it
        echo 'The random number is : '.rand(5,10).'<br>';//~The random number is : 9

        
    ?>
</body>
</html>