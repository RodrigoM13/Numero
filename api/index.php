
        <?php
            $numero = 5
            $Suma_Divisore= 2;
            for ($i = 1; $i <= $numero /2; $i++){
                if($numero % $i == 0){
                    $Suma_Divisore += $i;
                }
            }

            if ($Suma_Divisore == $numero && $numero > 0){
                echo "El numero ". $numero. "Es un numero perfecto" 
            }else{
                echo "El numero ". $numero. "No es un numero perfecto"
            }
        ?>
