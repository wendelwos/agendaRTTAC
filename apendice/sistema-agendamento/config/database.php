<?php
// Configuração do banco SQLite
$db_path = __DIR__ . '/../database/agendamentos.db';

try {
    $pdo = new PDO("sqlite:$db_path");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch(PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

// Função para simular wpdb
class SimpleDB {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function get_results($query) {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function get_var($query) {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    public function query($query) {
        return $this->pdo->exec($query);
    }
}

$wpdb = new SimpleDB($pdo);

// Funções auxiliares
function get_current_user_id() {
    return $_SESSION['user_id'] ?? 1;
}

function current_user_can($capability) {
    return false;
}

function limpaDados($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>