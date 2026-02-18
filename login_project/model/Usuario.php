<?php
//model/Usuario.php
require_once "config/Conexion.php";
class Usuario {
    private $db;
    
    public function __construct()
    {
        $this->db = (new Conexion())->conn;
    }

    public function login($username, $password) {
    $query = "SELECT * FROM usuarios WHERE username = :username"; // Busca al u
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":username", $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO :: FETCH_ASSOC); // Obtiene los datos del usuario

    // Verifica si el usuario existe y la contraseña es válida
    if ($user && password_verify($password, $user['password'])) {
        return $user; // Usuario autenticado

}
    }
    public function registrar($username, $password) {
    $hash = password_hash($password, PASSWORD_BCRYPT); // Encripta la contraseña
    $query = "INSERT INTO usuarios (username, password) VALUES (:username, :password)";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":username", $username);
    $stmt->bindParam(":password", $hash);
    return $stmt->execute(); // Inserta en la base de datos


    }

}

?>