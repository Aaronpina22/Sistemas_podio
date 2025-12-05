<?php
require_once CORE_PATH . 'Model.php';

/**
 * Modelo Content - Gestión de contenido editable
 */
class Content extends Model {
    
    /**
     * Obtener todo el contenido o una sección específica
     * @param string|null $section Nombre de la sección (null para todo)
     * @return array|null
     */
    public function get($section = null) {
        $content = $this->readJson(CONTENT_FILE);
        
        if (!$content) {
            return $this->getDefaultContent();
        }
        
        if ($section !== null) {
            return $content[$section] ?? null;
        }
        
        return $content;
    }
    
    /**
     * Actualizar un campo específico de una sección
     * @param string $section Nombre de la sección
     * @param string $field Nombre del campo
     * @param string $value Nuevo valor
     * @return bool|string True si éxito, mensaje de error si falla
     */
    public function update($section, $field, $value) {
        // Validar datos
        if (empty($section) || empty($field)) {
            return 'Sección y campo son requeridos';
        }
        
        // Obtener contenido actual
        $content = $this->get();
        
        if (!$content) {
            $content = [];
        }
        
        // Crear sección si no existe
        if (!isset($content[$section])) {
            $content[$section] = [];
        }
        
        // Actualizar campo
        $content[$section][$field] = $this->sanitize($value);
        
        // Guardar
        if ($this->save($content)) {
            return true;
        }
        
        return 'Error al guardar el contenido';
    }
    
    /**
     * Guardar todo el contenido
     * @param array $data Contenido completo
     * @return bool
     */
    public function save($data) {
        return $this->writeJson(CONTENT_FILE, $data);
    }
    
    /**
     * Obtener contenido por defecto
     * @return array
     */
    private function getDefaultContent() {
        return [
            'inicio' => [
                'titulo' => 'Sistema Institucional de Accesos',
                'descripcion' => 'Optimiza el control de acceso con seguridad y eficiencia.'
            ],
            'uso_sistema' => [
                'titulo' => 'Cómo funciona nuestro sistema',
                'paso1_titulo' => 'Registro',
                'paso1_desc' => 'El visitante se registra en el sistema',
                'paso2_titulo' => 'Verificación',
                'paso2_desc' => 'Se verifica la identidad y el motivo de la visita',
                'paso3_titulo' => 'Acceso',
                'paso3_desc' => 'Se otorga acceso temporal al área autorizada',
                'paso4_titulo' => 'Salida',
                'paso4_desc' => 'Se registra la salida del visitante'
            ],
            'empresa' => [
                'titulo' => 'Nuestra Empresa',
                'descripcion' => 'Somos líderes en soluciones de control de acceso',
                'mision_titulo' => 'Misión',
                'mision_desc' => 'Proporcionar soluciones de seguridad innovadoras',
                'vision_titulo' => 'Visión',
                'vision_desc' => 'Ser la empresa líder en tecnología de accesos'
            ],
            'footer' => [
                'direccion' => 'Dirección: Calle Principal #123',
                'contacto' => 'Contacto: info@sistema.com',
                'copyright' => 'Sistema Institucional. Todos los derechos reservados.'
            ]
        ];
    }
}
?>
