<?php 

    class Author {
          
         private int $id;
         private string $name;
         private int   $yearBorn;
         private string $country;


     public function __construct(int $id,string $name,int $yearBorn,string $country)
     {
        $this->id = $id;
        $this->name = $name;
        $this ->yearBorn = $yearBorn;
        $this->country = $country;
     }    

     public function getId(): int
     {
        return $this->id ;
     }

     public function getName():string
     {
        return $this->name;
     }

     public function getYearBorn():int
     {
        return $this->yearBorn;
     }

     public function getCountry():string 
     {
        return $this->country;
     }


     public function setId(int $id):void 
     {
        $this->id = $id;
     }

     public function setName (string $name):void
     {
        $this->name = $name;
     }
     public function setYearBorn(int $yearBorn):void
     {
        $this->yearBorn = $yearBorn;
     }
     public function setcountry(string $country):void
     {
        $this->country = $country;
     }
    }

