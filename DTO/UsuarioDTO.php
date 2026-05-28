<?php
class UsuarioDTO {
    public $id;
    public $username;
    public $password;
    public $rol;

    public function __construct($id = null, $username = '', $password = '', $rol = 'cajero') {
        $this->id = $id;
        $this->username = $username;
        $this->password = $password;
        $this->rol = $rol;
    }
}
?>
