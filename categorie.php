<?php

// 1- Initialisation d'un tableau de categories

$categories = [
    0 => [ "code" => "C0", "nom" => "categorie0",
            "produits" => [ 0 => [ "nom" => "savon",
                                    "reference" => "refSavon",
                                    "prix" => 1000,
                                    "quantite"  => 5 
                                 ],
                            1 => [ "nom" => "parfum",
                                    "reference" => "refPArfum",
                                    "prix" => 4000,
                                    "quantite"  => 25
                                 ]
                          ]
         ], 

    1 => [ "code" => "C1", "nom" => "categorie1",
            "produits" => []
         ]
];
var_dump($categories);

// 2- Afficher tous les categories qui n'ont pas de produits

    foreach($categories as $c){
        if (count($categories["produits"]) == 0)
            echo $categories["nom"];
    }


// 3- Enregistrement d'une nouvelle commande 

$codeValid = true;

do{
    $code = readline("Votre code : ");
    if (empty($code)){
        echo "le code est obligatoire. \n";
        $codeValid = true;
    }else{
        if($categories["code"] === $code){
            $codeValid = false;
            echo "Ce code existe deja. \n";
        }
    }
}while(!$codeValid);

$nomValid = true;

do{
    $nom = readline("Votre nom : ");
    if (empty($nom)){
    echo "le nom est obligatoire. \n";
    $nomValid = true;
    }else{
    if($categories["nom"] === $nom){
        $nomValid = false;
        echo "Ce nom existe deja. \n";
      }
    }
}while(!$nomValid);

$categorie = [
    "code" => $code,
    "nom" => $nom,
    $produits = []
];

$categories[] = $categorie;


// 4-Ajouter un produit a une categorie

$categorieExist = false;
$code = readline("Votre code : ");
foreach($categories as $key => $categorie){
    if($categorie["code"] === $code){
        $categorieExist = true;
        break;
    }
}
if($categorieExist){
    $nomValid = false;
    do{
        $nom = readline("Votre nom : ");
        if (empty($nom)){
        echo "le nom est obligatoire. \n";
        $nomValid = true;
        }else{
        if($categories["nom"] === $nom){
            $nomValid = false;
            echo "Ce nom existe deja. \n";
        }
        }
    }while($nomValid);

    $referenceValid= false;
    do{
        $reference = readline("saisir la reference : ");
        if (empty($reference)){
        echo "la reference est obligatoire. \n";
        $referenceValid  = true;
        }else{
        if($categories["reference"] === $reference){
            $referenceValid = false;
            echo "Cette reference existe deja. \n";
        }
        }
    }while($referenceValid);
    $prix = readline("Donner le prix : ");
    $quantite = readline("Donner la quantite: ");
    
    $produit = [
        "nom" => $nom,
        "reference" => $reference,
        "prix" => $prix,
        "quantite" => $quantite
    ];

     $categories[$index]["produits"][] = $produit;

}else{
    echo"La categorie n'existe pas....\n";
}

// 5-Ajout dune categorie et en affectant un produit

   do { 
        
        $code = readline("saisir le code :");
        if (empty($code)) {
            echo "le code est obligatoire \n";
             $codeIsValid = false;
        }else{
            foreach ($categories as  $categorie ) {
               if (($categorie["code"]) === $code) {
                $codeIsValid = false;
                echo "le code existe deja ...\n"; 
         }
       }  

     }

           

   } while (!$codeIsValid);
    
     $nomIsValid = true;
  do { 
        
        $nom = readline("saisir le nom : ");
        if (empty($nom)) {
            echo "le nom est obligatoire";
             $nomIsValid= false;
        }else{
            foreach ($categories as  $categorie ) {
               if (($categorie["nom"]) === $nom) {
                $nomIsValid = false;
                echo "le nom existe deja ..."; 
         }
       }  
}  } while (!$nomIsValid);

     $produits = [];
     do {
          
    $produit =   [
                "nom" => readline("saisir le nom : "),
                "reference" => readline("saisir la reference : "),
                "prix" => (int)readline("saisir le prix : "),
                "quantite" => (int)readline("saisir la quantité : ")
                  ];
          $produits[]= $produit;

          $choix = strtolower(readline(" voulez vous continuer  oui/non "));
          
     } while ($choix === "oui");

    $categorie  =   [
            "code" => $code,
            "nom" => $nom,
            "produits" =>  $produits 
         ];

    $categories[] = $categorie;
 
