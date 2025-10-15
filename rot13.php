<!DOCTYPE html>
<html>
    <head>

    </head>
    <body>
        <?php
            $str; $strArr = [];
            if(isset($_GET['stringa'])){
                $str = $_GET['stringa'];
                $strArr = str_split($str);
            }
            $critArr = [];
            for($i = 0; $i < count($strArr); $i++){
                $temp = ord($strArr[$i]);
                $temp = $temp + 13;
                $crit[$i] = chr($strArr[$i]);
            }
            $crit = implode('', $crit);

            echo $crit;
        ?>
    </body>
</html>