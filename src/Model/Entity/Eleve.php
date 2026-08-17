<?php

class Eleve{
    PRIVATE int $id;
    PRIVATE string $matricule;
    PRIVATE string $nom;
    PRIVATE string $prenom;


      public function __construct(
        int $id,
        string $matricule,
        string $nom,
        string $prenom,
    ) {
        $this->id = $id;
        $this->matricule = $matricule;
        $this->nom = $nom;
        $this->prenom= $prenom;
        
    } 


}

