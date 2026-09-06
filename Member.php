<?php

class Member
{
    public $name;
    public $memberId;
    public $borrowedBooks;

    public function __construct($name, $memberId)
    {
        $this->name = $name;
        $this->memberId = $memberId;
        $this->borrowedBooks = [];
    }

    public function showInfo()
    {
        echo "Nama      : " . $this->name . "<br>";
        echo "ID Member : " . $this->memberId . "<br>";

        if (count($this->borrowedBooks) > 0) {
            echo "Buku yang dipinjam:<br>";

            foreach ($this->borrowedBooks as $book) {
                echo "- " . $book->title . "<br>";
            }
        } else {
            echo "Buku yang dipinjam: Tidak ada<br>";
        }

        echo "<br>";
    }

    public function borrowBook($book)
    {
        if ($book->isBorrowed) {
            echo "Buku \"" . $book->title . "\" sedang dipinjam.<br><br>";
            return;
        }

        $book->isBorrowed = true;
        $this->borrowedBooks[] = $book;

        echo $this->name . " berhasil meminjam buku \""
            . $book->title . "\".<br><br>";
    }
}
?>