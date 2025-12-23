<?php
class News {
    private $conn;
    private $table_name = "news";

    public function __construct($db) {
        $this->conn = $db;
    }

   
    public function readAll() {
        $query = "SELECT n.title, n.content, n.created_at, u.username as author_name 
                  FROM " . $this->table_name . " n 
                  LEFT JOIN users u ON n.author_id = u.id 
                  ORDER BY n.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function create($title, $content, $author_id) {
        $query = "INSERT INTO " . $this->table_name . " (title, content, author_id) 
                  VALUES (:title, :content, :author_id)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':author_id', $author_id);
        
        return $stmt->execute();
    }
}
?>