<?php

class Books {
    public $title;
    public $author;
    public $status;

      public function __construct($title, $author, $status) {
        $this->title = $title;
        $this->author = $author;
        $this->status = $status;
    }

    public function displayBook($id, &$books) {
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

$books = [
    1 => [
        'title' => 'The Great Gatsby',
        'author' => 'F. Scott Fitzgerald',
        'status' => 'Available'
    ],
    2 => [
        'title' => '1984',
        'author' => 'George Orwell',
        'status' => 'Not available'
    ],
    3 => [
        'title' => 'Pride and Prejudice',
        'author' => 'Jane Austen',
        'status' => 'Available'
    ]
];


echo "\n\nWelcome to the Library\n";

$continue = 1;

while  ($continue == 1) {
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - Set the status of a book\n";
    echo "3 - quit\n\n";
    $choice = readline();

    switch ($choice) {
        case 1:
            echo $books->displayBook;
            break;
        case 2:
            echo $books->setStatus;
            break;
        case 3:
            echo "Goodbye!\n";
                $continue = 0;
            break;
        case 13:
            print_r($books); // hidden option to see full $books content
            break;
        default:
            echo "Invalid choice\n";
    };

}