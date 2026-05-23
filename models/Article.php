<?php

    3 class Article
    4 {
    5 // ---- Attributs prives ----
    6 private int $id;
    7 private string $titre ;
    8 private string $contenu ;
    9 private string $auteur ;
    10 private PDO $db;
    11
    12 // ---- Constructeur ----
    13 public function __construct (PDO $db , array $data = [])
    14 {
    15 $this ->db = $db;
    16 if (! empty ( $data )) {
    17 $this ->id = $data [’id ’] ?? 0;
    18 $this -> titre = $data [’titre ’] ?? ’’;
    19 $this -> contenu = $data [’contenu ’] ?? ’’;
    20 $this -> auteur = $data [’auteur ’] ?? ’’;
    21 }
    22 }
    23
    24 // ---- Getters ----
    25 public function getId (): int { return $this ->id; }
    26 public function getTitre (): string { return $this -> titre ;
    }
    27 public function getContenu (): string { return $this -> contenu
    ; }
    28 public function getAuteur (): string { return $this -> auteur ;
    }
    29
    30 // ---- Setters ----
    public function setTitre ( string $t): void { $this -> titre
    = $t; }
    32 public function setContenu ( string $c): void { $this -> contenu
    = $c; }
    33 public function setAuteur ( string $a): void { $this -> auteur
    = $a; }
    34
    35 // ---- CREATE ----
    36 public function create (): bool
    37 {
    38 $sql = " INSERT INTO articles (titre , contenu , auteur )
    39 VALUES (: titre , : contenu , : auteur )";
    40 $stmt = $this ->db -> prepare ( $sql );
    41 $stmt -> bindParam (’: titre ’, $this -> titre );
    42 $stmt -> bindParam (’: contenu ’, $this -> contenu );
    43 $stmt -> bindParam (’: auteur ’, $this -> auteur );
    44 return $stmt -> execute ();
    45 }
    46
    47 // ---- READ ( tous les articles ) ----
    48 public function findAll (): array
    49 {
    50 $sql = " SELECT id , titre , auteur , created_at
    51 FROM articles ORDER BY created_at DESC ";
    52 $stmt = $this ->db -> prepare ( $sql );
    53 $stmt -> execute ();
    54 return $stmt -> fetchAll ();
     }
    // ---- READ (un seul article ) ----
    public function findById (int $id): array | false
    {
        $sql = " SELECT * FROM articles WHERE id = :id LIMIT 1";
        $stmt = $this ->db -> prepare ( $sql );
        $stmt -> bindParam (’:id ’, $id , PDO :: PARAM_INT );
        $stmt -> execute ();
        return $stmt -> fetch ();
     }
     // ---- UPDATE ----
        public function update (int $id ): bool
        {
            $sql = " UPDATE articles
            SET titre = :titre , contenu = : contenu ,
            auteur = : auteur
            WHERE id = :id";
            $stmt = $this ->db -> prepare ( $sql );
            $stmt -> bindParam (’: titre ’, $this -> titre );
            $stmt -> bindParam (’: contenu ’, $this -> contenu );
            $stmt -> bindParam (’: auteur ’, $this -> auteur );
            $stmt -> bindParam (’:id ’, $id , PDO :: PARAM_INT );
        }
    // ---- DELETE ----
        public function delete (int $id ): bool
        {
            $sql = " DELETE FROM articles WHERE id = :id";
            $stmt = $this ->db -> prepare ( $sql );
            $stmt -> bindParam (’:id ’, $id , PDO :: PARAM_INT );
            return $stmt -> execute ();
        }
    }
?>
   