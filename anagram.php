<?php

$arg1 = $argv[1];

function findana($arg1)
{

    $op = fopen("anagram-master-dictionnaire.txt", 'r');
    while (($dico = fgets($op))) {
        $found = true;
        $tab = [];
        $dico = trim($dico);
        $lgm = strlen($dico);
        $lga = strlen($arg1);

        if ($lgm == $lga && $dico != $arg1) {
            $found = 0;

            for ($i = 0; $i < $lga; $i++) {
                if (isset($tab[$arg1[$i]])) {
                    $tab[$arg1[$i]]++;
                } else {
                    $tab[$arg1[$i]] = 1;
                }
            }

            for ($i = 0; $i < $lgm; $i++) {
                if (isset($tab[$dico[$i]])) {
                    $tab[$dico[$i]]--;
                } else {
                    $tab[$arg1[$i]] = -1;
                }
            }

            $ana = true;
            for ($i = 0; $i < $lga; $i++) {
                if ($tab[$arg1[$i]] != 0) {
                    $ana = false;
                    break;
                }
            }
            if ($ana) {
                echo $dico . PHP_EOL;
            }
        }
    }
    fclose($op);

}

findana($arg1);