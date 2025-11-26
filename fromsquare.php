<html>
    <body>
        <form>
            <input name="n"> 
            <input type="submit" value="square">
        </form>

        <?php
            $n = $_GET['n'];

            echo "The sum of * is". ($n*$n). "</br>";
            echo "The square has ".$n." sides"."</br>";
            for($i=1; $i<$n+1; $i++){
                for ($j=1; $j<$n+1; $j++){
                    echo "* ";
                }
                echo "</br>";
            }
        ?>
    </body>
</html>