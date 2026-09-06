<?php

class Book
{
    public $title;
    public $author;
    public $year;
    public $isBorrowed;

    public function __construct($title, $author, $year)
    {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->isBorrowed = false;
    }

    public function showInfo()
    {
        echo "Judul   : " . $this->title . "<br>";
        echo "Penulis : " . $this->author . "<br>";
        echo "Tahun   : " . $this->year . "<br>";

        if ($this->isBorrowed) {
            echo "Status  : Sedang dipinjam<br>";
        } else {
            echo "Status  : Tersedia<br>";
        }

        echo "<br>";
    }
}
?>