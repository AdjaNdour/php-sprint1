<?php

$choix = -1;

$wallets=[
    0=>['client'=>'Baila Wane','telephone'=>'771001010','code'=>1234,'solde'=>0],
    1=>['client'=>'Hawa Baila Wane','telephone'=>'774799479','code'=>0000,'solde'=>100000]
];
$transactions=[
    0=>['montant'=>1000,'indexClient'=>0],
    1=>['montant'=>-5000,'indexClient'=>0]
];



//---------------------------------------------Fonctions d'affichage ----------------------------------------------------------------------------------------------------
function affichage($message){
    echo $message;
}

function afficherMenu(){ 
    affichage("Menu Distributeur
> 1. Créer Wallet
> 2. Faire Dépôt
> 3. Faire Retrait
> 4. Lister les Transactions
> 0. Quitter
choix:  
");
} 

function afficherWallet(array $wallets):void{ //ok
    for($index = 0; $index < count($wallets); $index++){
       echo "| Titulaire:".$wallets[$index]['client'] ." | Telephone:" .$wallets[$index]['telephone']." | Solde:" .$wallets[$index]['solde']."\n";
    }
}

function afficherTransaction(array $transactions ,array $wallets):void{ //ok   
    foreach ($transactions as $index => $transaction) {
        $indexClient = $transaction['indexClient'];
        $client = $wallets[$indexClient];
        echo "| Titulaire : {$client['client']}" ."| Montant : {$transaction['montant']}\n";
    }
}

//---------------------------------------------Fonctions de saisie -------------------------------------------------------
function saisirWallet():array{ //ok

    $wallet=['client'=>'','telephone'=>'','code'=>0,'solde'=>0];
    $wallet['client'] = readline("Veuillez saisir un client :");
    $wallet['telephone'] = readline("Veuillez saisir un telephone :");
    $wallet['code'] = (int) readline("Veuillez saisir un code : ");
    $wallet['solde']= (int) readline("veuillez saisir un solde");

    return $wallet;
}

function saisieDepotOuRetrait():array{
    $depot=['montant'=>0,'indexClient'=>'','telephone'=>''];
    $depot['telephone'] = readline("Veuillez saisir le telephone:");
    $depot['montant'] = (int) readline("Veuillez saisir le montant de la transaction:");
    return $depot;
}

function saisieTransaction(array $newTrans):array{
    $transaction=['montant'=>0,'indexClient'=>''];
    $transaction['indexClient'] = $newTrans['indexClient'];
    $transaction['montant'] = $newTrans['montant'];
    return $transaction;
}

function resaisir($clef):string{
    return readline("Veuillez resaisir un ".$clef ." : \n");
}

//---------------------------------------------Fonctions de validation --------------------------------------------------

function validite($min,$max){  //ok
    do {
        $choix =  trim(fgets(STDIN));
        if ($choix < $min || $choix > $max) {
            affichage("veillez entrez une bonne valeur\n");
        }
    } while ($choix < $min || $choix > $max );
    return $choix;
}

function unicite($numero, $code ,array $wallets){ //ok
    foreach ($wallets as $wallet) {
        if ($wallet['telephone'] == $numero) {
            return $numero; 
        }
        if ($wallet['code'] == $code) {
            return $code; 
        }
    }
    return null;
}

function validateNumero($numero) {
    $numero = (string) $numero;
    $numero = str_replace(' ', '', $numero);
    $result = "";
    if (strlen($numero) == 4) {
        return $numero;
    }

    if (strlen($numero) != 9) {
        return null;
    }

    $indicateurs = ["77", "78", "76", "70", "75"];
    $result = "";

    for ($i = 0; $i < 2; $i++) {
        $result .= $numero[$i];
    }

    foreach ($indicateurs as $ind) {
        if ($result === $ind) {
            return $numero;
        }
    }

    return null;
}

function validationWallet(array $wallets,array $newWallet): array{
        do {
            if ($newWallet['client']==null) {
                affichage("votre nom ne doit pas etre vide \n");
                $newWallet['client'] = resaisir('client');
            } 
        } while ($newWallet['client']==null);

        do {
            if (!validateNumero($newWallet['telephone'])) {
                affichage("votre numero est invalide veillez en saisir un autre \n");
                $newWallet['telephone'] = resaisir('telephone');
            } 
        } while (!validateNumero($newWallet['telephone']));

        do {
            if (!validateNumero($newWallet['code'])) {
                affichage("votre code secret est invalide format 0000 \n");
                $newWallet['code'] = resaisir('code');
            }          
        } while (!validateNumero($newWallet['code']));
          
        do {
            $result = unicite($newWallet['telephone'], $newWallet['code'], $wallets);

            if ($result == $newWallet['telephone']) {
                affichage("Votre numéro existe déjà.\n");
                $newWallet['telephone'] = resaisir("telephone");
            } elseif ($result == $newWallet['code']) {
                affichage("Votre code existe déjà.\n");
                $newWallet['code'] = resaisir("code");
            }
        } while ($result !== null);

    return $newWallet;
}
function rechercheTelephone(array $wallets,string $telephone):int{
    foreach ($wallets as $index => $wallet) {
        if ($wallet['telephone']==$telephone) {
            return $index;
        }
    }
    return -1;
}

function validationDepot(array $wallets, array $newDepot):array {
    do {
        $index = rechercheTelephone($wallets, $newDepot['telephone']);
        if ($index == -1) {
            affichage("numero non existant veiller ressaire \n");
            $newDepot['telephone']=resaisir('telephone'); 
        }
    } while ($index == -1);   
    $newDepot['indexClient']=$index;
    return $newDepot;
}
function validationRetrait(array $wallets, array $newRetrait):?array {
    do {
        $index = rechercheTelephone($wallets, $newRetrait['telephone']);
        if ($index == -1) {
            affichage("numero non existant veiller ressaire \n");
            $newRetrait['telephone']=resaisir('telephone'); 
        }
    } while ($index == -1);
    if ($wallets[$index]['solde'] == 0) {
        affichage("votre solde est nul, vous ne pouvez pas faire de retrait merci.\n");
        return null;
    }
    do {
        if ($newRetrait['montant'] <= 0 || $newRetrait['montant'] > $wallets[$index]['solde']) {
            affichage("Le montant doit être strictement positif et inférieur ou égal au solde ". $wallets[$index]['solde'].".\n");
                    $newRetrait['montant']=resaisir('montant'); 
        }
    } while ($newRetrait['montant'] <= 0 || $newRetrait['montant'] > $wallets[$index]['solde']);

    $newRetrait['indexClient']=$index;
    return $newRetrait;
}


function gererSolde(array &$wallets, int $index, int $montant, bool $addition): void {
    if ($addition) {
        $wallets[$index]['solde'] += $montant;
    }else{
        $wallets[$index]['solde'] -= $montant;
    }
}
//---------------------------------------------Fonctions metier------------------------------------------------------------
function creerWallet(array $newWallet, array &$wallets){ //ok
    array_push($wallets,$newWallet);
    // $wallets[]=$newWallet;
}
 
function faireTransaction(array $newtransaction, array &$transaction){ //ok
    array_push($transaction,$newtransaction);
}

//----------------------------------------------Menu et Case --------------------------------------------------------------

function choice() : int {
    afficherMenu();
    $choix = validite(0,4);
    return $choix;
}

do {
    $c = choice();

    switch ($c) {
        case 1:
            $newWallet = saisirWallet();
            $newWallet = validationWallet($wallets,$newWallet);
            creerWallet($newWallet,$wallets);
            afficherWallet($wallets);
            break;        
        case 2:
            $newDepot = saisieDepotOuRetrait();
            $newDepotAvecIndex = validationDepot($wallets,$newDepot);
            $newTrans = saisieTransaction($newDepotAvecIndex);
            gererSolde($wallets, $newTrans['indexClient'], $newTrans['montant'],true);
            faireTransaction($newTrans,$transactions);
            break;        
        case 3:
            $newRetrait = saisieDepotOuRetrait();
            $newRetraitAvecIndex = validationRetrait($wallets,$newRetrait);
            if (!$newRetraitAvecIndex) {
                break;
            };
            $newTrans = saisieTransaction($newRetraitAvecIndex);
            gererSolde($wallets, $newTrans['indexClient'], $newTrans['montant'],false);
            $newTrans['montant'] *= -1;
            faireTransaction($newTrans,$transactions);            
            break;           
        case 4:
            afficherTransaction($transactions,$wallets);
            break;        
        default:
            echo " au revoir \n";
            break;
    }

} while ($c != 0 );


?>