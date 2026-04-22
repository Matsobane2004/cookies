
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <body>
        <?php
        setcookie("firstname", "Smilo", time() + 3600);
        setcookie("lastname", "Mokoena", time() + 3600);
        setcookie("studentnumber", "12345678", time() + 3600);
        setcookie("timecreated", date("H:i:s"), time() + 3600);


        echo "First Name: " . $_COOKIE["firstname"] . "<br>";
        echo "Last Name: " . $_COOKIE["lastname"] . "<br>";
        echo "Student Number: " . $_COOKIE["studentnumber"] . "<br>";
        echo "Time Created: " . $_COOKIE["timecreated"] . "<br>";
        ?>
    </body>
</html>
