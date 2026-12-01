<?php

function check_password($step1, $step2, $step3, $step4){

    if($step1 && $step2 && $step3 && $step4){

        echo "Password accepted!" . PHP_EOL;

        return true;

    }

    else {

        echo "Password not accepted! Try again!" . PHP_EOL;

        return false;

    }

}

// Stampa solo le regole che non sono state rispettate
function show_missing_rules($check_length, $check_number, $check_special, $check_uppercase){

    if (!$check_length) {

        echo "- Regola non rispettata: almeno 8 caratteri" . PHP_EOL;
    }

    if (!$check_number) {

        echo "- Regola non rispettata: almeno un numero" . PHP_EOL;
    }


    if (!$check_special) {

        echo "- Regola non rispettata: almeno un carattere speciale" . PHP_EOL;
    }


    if (!$check_uppercase) {

        echo "- Regola non rispettata: almeno una lettera maiuscola" . PHP_EOL;

    }

}

$password_accepted = false;

while ($password_accepted === false) {

    $password = readline("Inserisci la password: ");

    // Se l'utente chiude l'input (Ctrl+D) esco, altrimenti il ciclo non finirebbe mai
    if ($password === false) {

        exit;

    }

    // Prima controllo solo la lunghezza, gli altri controlli partono falsi
    $check_length = strlen($password) >= 8;

    $check_number = false;

    $check_special = false;

    $check_uppercase = false;

    // Guardo un carattere alla volta
    for ($i = 0; $i < strlen($password); $i++) {

        $character = $password[$i];

        if (ctype_digit($character)) {

            $check_number = true;

        } elseif (ctype_upper($character)) {

            $check_uppercase = true;

        } elseif (!ctype_alnum($character)) {

            $check_special = true;

        }

    }

    $password_accepted = check_password($check_length, $check_number, $check_special, $check_uppercase);

    if ($password_accepted === false) {

        show_missing_rules($check_length, $check_number, $check_special, $check_uppercase);
        
    }

}