<?php
require_once("../models/Note.php");

class NoteDAO{
    
    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function getNotes(){
        $st=$this->pdo->prepare("SELECT * FROM notes");
        $st->execute();

        return($st->fetchAll(PDO::FETCH_CLASS, NOTE::class));
    }

    public function getNote(string $uuid){
        $st=$this->pdo->prepare("SELECT * FROM notes WHERE uuid = :uuid");
        $st->execute([":uuid" => $uuid]);

        return($st->fetch(PDO::FETCH_CLASS, NOTE::class));
    }

    public function deleteNote(string $uuid){
        $st=$this->pdo->prepare("DELETE FROM notes WHERE uuid = :uuid");
        $st->execute([":uuid" => $uuid]);
    }

    public function updateNote(Note $note){
        $st=$this->pdo->prepare("UPDATE notes SET title = :title, content = :content, updated = NOW() WHERE uuid = :uuid");
        $st->execute([
            ":uuid" => $note->getUuid(),
            ":title" => $note->getTitle(),
            ":content" => $note->getContent()
            ]);
    }

}

?>