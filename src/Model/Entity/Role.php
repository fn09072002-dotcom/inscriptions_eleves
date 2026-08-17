<?php

class Role{
    PRIVATE int $id;
    PRIVATE string $nom;


    public function __construct(
        int $id,
        string $nom,
    ){
        $this->id = $id;
        $this->nom = $nom;
    }
}