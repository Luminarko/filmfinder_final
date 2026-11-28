<?php

class Movie {
    private $movie_data;
    private $query;

    public function __construct($db_connect) {
        $this->query = "SELECT id, name, author, make_year, genre, descript, csfd_rating, pic FROM Movie";

        $this->movie_data = mysqli_query(
            $db_connect,
            $this->query
        );

        if (!$this->movie_data) {
            die("Chyba SQL: " . mysqli_error($db_connect));
        }
    }

    public function get_data() {
        $movie = [];

        while ($row = mysqli_fetch_assoc($this->movie_data)) {
            $movie[] = [
                "id" => $row['id'],
                "name" => $row['name'],
                "author" => $row['author'],
                "make_year" => $row['make_year'],
                "genre" => $row['genre'],
                "desc" => $row['descript'],
                "csfd" => $row['csfd_rating'],
                "pic" => $row['pic']
            ];
        }

        return $movie;
    }
}
?>