<?php

class Books {
    public $title;
    public $author;
    public $status;

      

    public function displayBook(&$books) {
         foreach ($books as $id => $book) {
                echo "ID: {$id} // Title: ". $book['title'] . " // Author: " . $book['author']. "// Status: ". $book["status"] . "\n\n";
            }
    }
    public function setStatus(&$books) {
        $id = readline("Enter book ID you want to set the status of: ");
        $setStatus = readline("Input the status you want to set: ");
        $books[$id] = ['status' => $setStatus];
    }
}
