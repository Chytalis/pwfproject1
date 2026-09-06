<?php

require_once "Book.php";
require_once "Member.php";
require_once "DigitalBook.php";


// Membuat object Book
$book1 = new Book("Laskar Pelangi", "Andrea Hirata", 2005);
$book2 = new Book("Bumi Manusia", "Pramoedya Ananta Toer", 1980);
$book3 = new Book("Negeri 5 Menara", "Ahmad Fuadi", 2009);


// Membuat object DigitalBook
$digitalBook1 = new DigitalBook(
    "Pemrograman PHP",
    "Budi Raharjo",
    2024,
    5
);


// Membuat object Member
$member1 = new Member("Andi", "M001");
$member2 = new Member("Budi", "M002");


// Daftar buku
$books = [
    $book1,
    $book2,
    $book3,
    $digitalBook1
];


// Daftar member
$members = [
    $member1,
    $member2
];


// Menampilkan informasi buku
echo "<h2>DAFTAR BUKU</h2>";

foreach ($books as $book) {
    $book->showInfo();
}


// Menampilkan informasi member
echo "<h2>DAFTAR MEMBER</h2>";

foreach ($members as $member) {
    $member->showInfo();
}


// Simulasi peminjaman
echo "<h2>SIMULASI PEMINJAMAN</h2>";

$member1->borrowBook($book1);
$member2->borrowBook($book2);


// Menampilkan kondisi setelah peminjaman
echo "<h2>KONDISI SETELAH PEMINJAMAN</h2>";

echo "<h3>Daftar Buku</h3>";

foreach ($books as $book) {
    $book->showInfo();
}


echo "<h3>Daftar Member</h3>";

foreach ($members as $member) {
    $member->showInfo();
}

?>