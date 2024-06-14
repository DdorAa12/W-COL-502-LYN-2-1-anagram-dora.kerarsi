<?php

$arg1 = $argv[1];

function findana($arg1)
{

    $op = fopen("anagram-master-dictionnaire.txt", 'r');
    while (($dico = fgets($op))) {
        $found = true ;
        $tab = [];
        $dico = trim($dico);
        $lgm = strlen($dico);
        $lga = strlen($arg1);

        if ($lgm == $lga) {
            $found = 0 ;

            for ($i = 0; $i < $lgm; $i++) {
                for ($j = 0; $j < $lgm; $j++) {
                    if ($arg1[$i] == $dico[$j] ) {
                        $found ++;
                        break;
                        
                    }
                  
                }
            }
        
        if($found == $lgm && $dico != $arg1){
            echo $dico . PHP_EOL;
        }
        }

    }
    fclose($op);
}

findana($arg1);