<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Magic Constants</title>
</head>
<body style="background-color: black;color:white;">
    
    <?php
        //The magic constant in PHP language
        //We have 7 magic constants
        //__DIR__ return the source or adresse file of webpage
        echo __DIR__.'<br>'; //C:\xampp\htdocs\PreparationPHP\Tests\04052025

        //__FILE__ return the full adresse file of webpage
        echo __FILE__.'<br>';//C:\xampp\htdocs\PreparationPHP\Tests\04052025\03-php-magic-constants.php

        //__FUNCTION__ return name a function and work it inside a function
        function myFunction(){
            echo __FUNCTION__.'<br>';
        };
        myFunction(); //myFunction

        //__LINE__ return the number line of the code
        echo __LINE__.'<br>'; //26

        //__METHOD__ retun name of method
        
        
    ?>
</body>
</html>