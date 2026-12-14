<?php 
   

   class Category{
     
     private int $id;
     private string $category;
     private int $nbrBook;

     public function __construct(int $id,string $category,int $nbrBook)
     {
        $this->id = $id;    
         $this->category = $category;
          $this->nbrBook = $nbrBook ;
     }

     public function getId():int
     {
        return $this->id;
     }

     public function getCategory():string
     {
        return $this->category;
     }

     public function getNbrBook():int
     {
        return $this->nbrBook;
     }

     public function setId(int $id): void 
     {
        $this->id=$id;
     }
     public function setCategory(string $category):void
     {
        $this->category=$category;
     }
     public function setNbrBook(int $nbrBook):void
     {
        $this->nbrBook=$nbrBook;
     }
   }