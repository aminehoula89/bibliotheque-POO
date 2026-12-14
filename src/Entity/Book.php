<?php
   
   class Book {
     private int   $id;
     private string $title;
     private int $categoryId;
     private int  $authorId;
     private int  $year;
     private ?string $img;


     public function  __construct($id,$title,$categoryId,$authorId,$year,$img)
     {
        $this->id = $id;
        $this->title = $title;
        $this->categoryId = $categoryId;
        $this->authorId = $authorId;
        $this->year =$year;
        $this->img =$img;
     }
     
      public function getId ()
      {
        return $this->id;
      }

      public function getTitle()
      {
        return $this->title;
      }

      public function getCategoryId()
      {
        return $this->categoryId;
      }

      public function getAuthorId()
      {
        return $this->authorId;
      }

      public function getYear()
      {
        return $this->year;
      }

      public function getImg()
      {
        return $this->img;
      }

      public function setTitle($title)
      {
        $this->title =$title;
      }

      public function setCategoryId($categoryId)
      {
        $this->categoryId = $categoryId;
      }

      public function setAuthorId($authorId)
      {
        $this->authorId = $authorId;
      }
      

      public function setYear($year)
      {
        $this->year = $year;
      } 

      public function setImg($img)
      {
        $this->img = $img;
      }

   } //private int   $id;
     //private string $title;
     //private int $categoryId;
     //private int  $authorId;
     //private int  $year;
     //private string $img;