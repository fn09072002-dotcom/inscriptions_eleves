<?php

class Inscription{
    PRIVATE int $id;
    PRIVATE int $eleveId;
    PRIVATE int $classeId;
    private int $anneeScolaireId;




      public function __construct(
        int $id,
        int $eleveId,
        int $classId,
        int $anneeScolaireId,

    ) {
        $this->id = $id;
        $this->eleveId = $eleveId;
        $this->classeId = $classeId;
        $this->anneeScolaireId= $anneeScolaireId;
        
    } 


}