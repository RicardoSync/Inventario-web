<?php
require_once __DIR__ . '/../DTO/UsuarioDTO.php';

class UsuarioDAO {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
        $stmt->execute([$username]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new UsuarioDTO($row['id'], $row['username'], $row['password'], $row['rol']);
        }
        return null;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM usuarios");
        $usuarios = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $usuarios[] = new UsuarioDTO($row['id'], $row['username'], $row['password'], $row['rol']);
        }
        return $usuarios;
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new UsuarioDTO($row['id'], $row['username'], $row['password'], $row['rol']);
        }
        return null;
    }

    public function create(UsuarioDTO $usuario) {
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (username, password, rol) VALUES (?, ?, ?)");
        return $stmt->execute([$usuario->username, $usuario->password, $usuario->rol]);
    }

    public function update(UsuarioDTO $usuario) {
        if (!empty($usuario->password)) {
            $stmt = $this->pdo->prepare("UPDATE usuarios SET username = ?, password = ?, rol = ? WHERE id = ?");
            return $stmt->execute([$usuario->username, $usuario->password, $usuario->rol, $usuario->id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE usuarios SET username = ?, rol = ? WHERE id = ?");
            return $stmt->execute([$usuario->username, $usuario->rol, $usuario->id]);
        }
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
