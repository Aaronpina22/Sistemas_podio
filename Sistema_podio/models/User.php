<?php
/**
 * User - Modelo para la tabla usuarios
 */
class User extends Model {
  
  /**
   * Autentica un usuario con sus credenciales
   * @param string $usuario Nombre de usuario
   * @param string $clave Contraseña
   * @return array|false Datos del usuario o false si falla
   */
  public function authenticate($usuario, $clave) {
    $sql = "
      SELECT
        id AS user_id,
        usuario,
        clave,
        rol AS rol_id
      FROM usuarios
      WHERE usuario = $1
    ";
    
    $result = $this->queryRaw($sql, [$usuario]);
    
    if ($result && pg_num_rows($result) === 1) {
      $userData = pg_fetch_assoc($result);
      pg_free_result($result);
      
      // Verificar contraseña
      if (password_verify($clave, $userData['clave'])) {
        return $userData;
      }
    }
    
    return false;
  }
  
  /**
   * Obtiene un usuario por su ID
   * @param int $id ID del usuario
   * @return array|null Datos del usuario
   */
  public function getById($id) {
    $sql = "
      SELECT
        id,
        usuario,
        rol
      FROM usuarios
      WHERE id = $1
    ";
    
    $users = $this->query($sql, [$id]);
    return $users[0] ?? null;
  }
  
  /**
   * Convierte el ID de rol a nombre
   * @param int $rolId ID del rol
   * @return string Nombre del rol
   */
  public function getRoleName($rolId) {
    switch ($rolId) {
      case 1:
        return "Admin";
      case 2:
        return "Recepcionista";
      case 3:
        return "Consulta";
      default:
        return "Invitado";
    }
  }
  
  /**
   * Obtiene todos los usuarios
   * @return array Lista de usuarios
   */
  public function getAll() {
    $sql = "
      SELECT
        id,
        usuario,
        rol
      FROM usuarios
      ORDER BY usuario ASC
    ";
    
    return $this->query($sql);
  }
  /**
   * Crea un nuevo usuario
   * @param array $data Datos del usuario
   * @return bool Resultado
   */
  public function create($data) {
    $sql = "
      INSERT INTO usuarios (usuario, clave, rol)
      VALUES ($1, $2, $3)
    ";
    
    // Hashear contraseña
    $claveHash = password_hash($data['clave'], PASSWORD_DEFAULT);
    
    return $this->queryRaw($sql, [
      $data['usuario'],
      $claveHash,
      $data['rol']
    ]);
  }
  
  /**
   * Actualiza un usuario existente
   * @param int $id ID del usuario
   * @param array $data Datos a actualizar
   * @return bool Resultado
   */
  public function update($id, $data) {
    $sql = "
      UPDATE usuarios
      SET usuario = $1, rol = $2
      WHERE id = $3
    ";
    
    return $this->queryRaw($sql, [
      $data['usuario'],
      $data['rol'],
      $id
    ]);
  }
  
  /**
   * Actualiza la contraseña de un usuario
   * @param int $id ID del usuario
   * @param string $clave Nueva contraseña
   * @return bool Resultado
   */
  public function updatePassword($id, $clave) {
    $sql = "
      UPDATE usuarios
      SET clave = $1
      WHERE id = $2
    ";
    
    $claveHash = password_hash($clave, PASSWORD_DEFAULT);
    
    return $this->queryRaw($sql, [$claveHash, $id]);
  }
  
  /**
   * Elimina un usuario
   * @param int $id ID del usuario
   * @return bool Resultado
   */
  public function delete($id) {
    $sql = "DELETE FROM usuarios WHERE id = $1";
    return $this->queryRaw($sql, [$id]);
  }

  /**
   * Obtiene estadísticas básicas
   */
  public function getStats() {
    $sqlUsers = "SELECT COUNT(*) as total FROM usuarios";
    $resultUsers = $this->query($sqlUsers);
    
    // Asumiendo que existe la tabla visitantes para estadísticas globales
    // Si no existe, solo devolvemos usuarios
    $stats = [
      'users' => $resultUsers[0]['total']
    ];
    
    return $stats;
  }
}
?>
