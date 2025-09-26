<?php

$books = [
    1 => [
        'title' => 'The Great Gatsby',
        'author' => 'F. Scott Fitzgerald',
        'status' => 'avaible'
    ],
    2 => [
        'title' => '1984',
        'author' => 'George Orwell',
        'status' => 'avaible'
    ],
    3 => [
        'title' => 'Pride and Prejudice',
        'author' => 'Jane Austen',
        'status' => 'avaible'
    ]
];

function addBook(&$author, &$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $books[] = ['title' => $title, 'author' => $author];
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

function displayAllBooks($id,$books) {
foreach ($books as $id => $book) {
    echo "ID: {$id} // Title: ". $book['title'] . " // Author: " . $book['author']. " // Status: ". $book['status']. "\n\n";
    }
}
function displayBook($id,&$books) {
    echo "ID: {$id} // Title: ". $books['title'] . " // Author: " . $books['author']. " // Status: ". $books['status']. "\n\n";
}    
function setStatus() {
    $set = readline("Select Status: ");
    if ($set == "not avaible") {
        echo "ID: {$id} // Title: ". $books['title'] . " // Author: " . $books['author']. "Status: ". $books[$status = 'not avaible' ]. "\n\n";
    }
    else {
        $status = 'avaible';    
    
    }
}


echo "\n\nWelcome to the Library\n";

do {
    $continue = true;
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "5 - set status\n\n";
    echo "6 - quit\n\n";
    $choice = readline();

    switch ($choice) {
        case 1:
            displayAllBooks($id, $books);
            break;
        case 2:
            $id = readline("Enter book id: ");
            displayBook($id,$books[$id]);

            break;
        case 3:
            addBook($author,$books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 6:
            echo "Goodbye!\n";
            $continue = false;
            break;
        case 5:
            $id = readline("Enter book id: ");
            setStatus();    
        case 13:
            print_r($books); // hidden option to see full $books content
            break;
        default:
            echo "Invalid choice\n";
    };

} while ($continue == true);