<?php
require_once('book.php');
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

function addBook(&$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter an author: ");
    $books[] = ['title' => $title, 'author' => $author];
}

function setStatus(&$books) {
$id = readline("Enter book ID you want to set the status of: ");
$setStatus = readline("Input the status you want to set: ");
$books[$id] = ['status' => $setStatus];
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

function displayBook($id, &$book) {
    echo "ID: {$id} // Title: ". $book['title'] . " // Author: " . $book['author']. "// Status: ". $book["status"] . "\n\n";
}


echo "\n\nWelcome to the Library\n";

$continue = 1;

while  ($continue == 1) {
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "5 - Set the status of a book\n";
    echo "6 - quit\n\n";
    $choice = readline();

    switch ($choice) {
        case 1:
            foreach ($books as $id => $book) {
                displayBook($id, $book);
            }

            break;
        case 2:
            $id = readline("Enter book id: ");
            displayBook($id, $books[$id]);
            break;
        case 3:
            addBook($books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 5:
            echo setStatus($books);
            break;
        case 6:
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