<?php

class book{
    public $title;
    public $author;
    public $year;
    public $isAvailable;

    public function __construct($Title, $Author, $Year){
        $this->title = $Title;
        $this->author = $Author;
        $this->year = $Year;
        $this->isAvailable = true;
    }

    public function borrowBook(){
        if($this->isAvailable){
            $this->isAvailable = false;
            return "You have borrowed the book: " . $this->title . "\n";
        } else {
            return "Sorry, the book: " . $this->title . " is currently unavailable.\n";
        }
    }

    public function returnBook(){
        if(!$this->isAvailable){
            $this->isAvailable = true;
            return "You have returned the book: " . $this->title . "\n";
        } else {
            return "The book: " . $this->title . " was not borrowed.\n";
        }
    }

    public function displayInfo(){
        return "Title: " . $this->title . "\n".
                "Author: " . $this->author . "\n".
                "Year: " . $this->year . "\n".
                "Availability: " . ($this->isAvailable ? "Available" : "Not Available") . "\n";
    }
}

class library extends book{
    public function deleteBook(){
        return "The book: " . $this->title . " has been deleted from the library.\n";
    }
}

$book1 = new book("The Great Gatsby", "F. Scott Fitzgerald", 1925);
$book2 = new book("To Kill a Mockingbird", "Harper Lee", 1960);

echo $book1->displayInfo();
echo "<br>";
echo $book1->borrowBook();
echo "<br>";
echo $book1->displayInfo();
echo "<br>";
echo $book1->returnBook();
echo "<br>";
echo $book1->displayInfo();
?>