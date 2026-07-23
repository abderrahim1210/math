<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Operators</title>
</head>
<body style="background-color: black;color:white">
    
    <?php

        print('--- Assignement Operators ---<br>');
        //Addition
        $a = 10;
        $b = 10;
        echo 'Addition : ',$a + $b,'<br>'; //20

        //Substarction
        echo'Substraction : ', $a - $b,'<br>'; //0

        //Multiplication
        echo 'Multiplication : ',$a * $b,'<br>'; //100

        //Division
        echo 'Division : ',$a / $b,'<br>'; //1

        //Reste
        echo 'Reste : ',$a % $b,'<br>'; //0

        //Pow
        echo 'Pow : ',$a ** $b,'<br>'; //10000000000

        print('--- Assignement Operators ---<br>');
        //We have a $a = 10 and $b = 10
        //x = y
        echo 'a = b => ',$a = $b,'<br>'; //10

        //x += y
        echo 'a = a + b => ',$a += $b,'<br>'; //20

        //x -= y
        echo 'a = a - b => ',$a -= $b,'<br>'; //10

        //x *= y
        echo 'a = a * b => ',$a *= $b,'<br>'; //100

        //x /= y
        echo 'a = a / b => ',$a /= $b,'<br>'; //10

        //x %= y
        echo 'a = a % b => ',$a %= $b,'<br>'; //0

        print('--- Comparison Operators ---<br>');

        //x == y
        function first_comparison($a,$b){
            if($a == $b){
                echo 'True';
            }
            else{
                echo 'False';
            }
        }
        first_comparison(10,10); //True
        print '<br>';

        //x === y
        function second_comparison($a,$b){
            if($a === $b){
                echo 'True';
            }
            else{
                echo 'False';
            }
        }
        second_comparison(20,'10'); //Flase
        print '<br>';

        function third_comparison($a,$b){
            if($a != $b){
                echo 'True';
            }
            else{
                echo 'False';
            }
        }
        third_comparison(10,20);//True
        print '<br>';
        third_comparison(10,10);//False
        print '<br>';

        function fourth_comparison($a,$b){
            if($a <> $b){
                echo 'True';
            }
            else{
                echo 'False';
            }
        }
        fourth_comparison(30,20);//True
        print '<br>';
        fourth_comparison(30,30);//False
        print '<br>';

        function fifth_comparison($a,$b){
            if($a !== $b){
                echo 'True';
            }
            else{
                echo 'False';
            }
        }
        fifth_comparison(25,50);//True
        print '<br>';
        fifth_comparison(50,50);//False
        print '<br>';

        $nbr = rand(1,10);
        if($nbr > 5 and $nbr < 7){
            echo 'The number is '.$nbr; //6
        }
        else{
            echo "I can't fint the number.";
        }
        print '<br>';

        $nbr1 = rand(1,100);
        if($nbr1 >= 50){
            echo 'The number is : '.$nbr1;
        }
        else{
            echo "I can't find the number .";
        }
    ?>
</body>
</html>