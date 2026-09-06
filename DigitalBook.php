<?php

require_once "Book.php";

class DigitalBook extends Book
{
    public $fileSize;

    public function __construct($title, $author, $year, $fileSize)
    {
        parent::__construct($title, $author, $year);
        $this->fileSize = $fileSize;
    }

    public function showInfo()
    {
        echo "Judul      : " . $this->title . "<br>";
        echo "Penulis    : " . $this->author . "<br>";
        echo "Tahun      : " . $this->year . "<br>";
        echo "Ukuran File: " . $this->fileSize . " MB<br>";

        if ($this->isBorrowed) {
            echo "Status     : Sedang dipinjam<br>";
        } else {
            echo "Status     : Tersedia<br>";
        }

        echo "<br>";
    }
}
?>