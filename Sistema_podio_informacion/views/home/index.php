<?php 
// Incluir header
require_once VIEWS_PATH . 'layouts/header.php';
?>

<main>
  <section id="inicio" class="hero">
    <h1 id="inicio-titulo"><?php echo $contenido['inicio']['titulo']; ?></h1>
    <?php if ($esAdmin): ?> <button class="edit-btn" data-section="inicio" data-field="titulo" data-target="inicio-titulo">✏️</button> <?php endif; ?>
    
    <p id="inicio-desc"><?php echo $contenido['inicio']['descripcion']; ?></p>
    <?php if ($esAdmin): ?> <button class="edit-btn" data-section="inicio" data-field="descripcion" data-target="inicio-desc">✏️</button> <?php endif; ?>
    
    <div class="cta">
      <a href="#uso-sistema">Ver cómo funciona</a>
      <a href="#empresa">Solicita una demo</a>
    </div>
  </section>

  <section id="uso-sistema" class="timeline-horizontal">
    <h2 id="uso-titulo"><?php echo $contenido['uso_sistema']['titulo']; ?></h2>
    <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="titulo" data-target="uso-titulo">✏️</button> <?php endif; ?>

    <div class="timeline-flow">
      <div class="step">
        <div class="circle">1</div>
        <h3 id="uso-paso1-titulo"><?php echo $contenido['uso_sistema']['paso1_titulo']; ?></h3>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="paso1_titulo" data-target="uso-paso1-titulo">✏️</button> <?php endif; ?>
        <p id="uso-paso1-desc"><?php echo $contenido['uso_sistema']['paso1_desc']; ?></p>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="paso1_desc" data-target="uso-paso1-desc">✏️</button> <?php endif; ?>
      </div>
      <div class="arrow">→</div>
      <div class="step">
        <div class="circle">2</div>
        <h3 id="uso-paso2-titulo"><?php echo $contenido['uso_sistema']['paso2_titulo']; ?></h3>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="paso2_titulo" data-target="uso-paso2-titulo">✏️</button> <?php endif; ?>
        <p id="uso-paso2-desc"><?php echo $contenido['uso_sistema']['paso2_desc']; ?></p>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="paso2_desc" data-target="uso-paso2-desc">✏️</button> <?php endif; ?>
      </div>
      <div class="arrow">→</div>
      <div class="step">
        <div class="circle">3</div>
        <h3 id="uso-paso3-titulo"><?php echo $contenido['uso_sistema']['paso3_titulo']; ?></h3>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="paso3_titulo" data-target="uso-paso3-titulo">✏️</button> <?php endif; ?>
        <p id="uso-paso3-desc"><?php echo $contenido['uso_sistema']['paso3_desc']; ?></p>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="paso3_desc" data-target="uso-paso3-desc">✏️</button> <?php endif; ?>
      </div>
      <div class="arrow">→</div>
      <div class="step">
        <div class="circle">4</div>
        <h3 id="uso-paso4-titulo"><?php echo $contenido['uso_sistema']['paso4_titulo']; ?></h3>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="paso4_titulo" data-target="uso-paso4-titulo">✏️</button> <?php endif; ?>
        <p id="uso-paso4-desc"><?php echo $contenido['uso_sistema']['paso4_desc']; ?></p>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="uso_sistema" data-field="paso4_desc" data-target="uso-paso4-desc">✏️</button> <?php endif; ?>
      </div>
    </div>
  </section>

  <section id="equipo">
    <h2>Equipo de desarrollo</h2>
    <div class="grid" id="equipo-grid">
      <div class="card"><h3>Williamgel Mora</h3><p>Backend</p></div>
      <div class="card"><h3>Aarón Piña</h3><p>Frontend</p></div>
      <div class="card"><h3>Jaiker Figueredo</h3><p>Fullstack</p></div>
    </div>
    <img src="<?php echo $this->baseUrl('assets/grupo.jpg'); ?>" alt="Equipo de desarrollo" class="foto-grupal" />
  </section>

  <section id="empresa">
    <h2 id="empresa-titulo"><?php echo $contenido['empresa']['titulo']; ?></h2>
    <?php if ($esAdmin): ?> <button class="edit-btn" data-section="empresa" data-field="titulo" data-target="empresa-titulo">✏️</button> <?php endif; ?>
    
    <p id="empresa-desc"><?php echo $contenido['empresa']['descripcion']; ?></p>
    <?php if ($esAdmin): ?> <button class="edit-btn" data-section="empresa" data-field="descripcion" data-target="empresa-desc">✏️</button> <?php endif; ?>

    <div class="empresa-info">
      <div class="card">
        <h3 id="empresa-mision-titulo"><?php echo $contenido['empresa']['mision_titulo']; ?></h3>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="empresa" data-field="mision_titulo" data-target="empresa-mision-titulo">✏️</button> <?php endif; ?>
        <p id="empresa-mision-desc"><?php echo $contenido['empresa']['mision_desc']; ?></p>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="empresa" data-field="mision_desc" data-target="empresa-mision-desc">✏️</button> <?php endif; ?>
      </div>
      <div class="card">
        <h3 id="empresa-vision-titulo"><?php echo $contenido['empresa']['vision_titulo']; ?></h3>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="empresa" data-field="vision_titulo" data-target="empresa-vision-titulo">✏️</button> <?php endif; ?>
        <p id="empresa-vision-desc"><?php echo $contenido['empresa']['vision_desc']; ?></p>
        <?php if ($esAdmin): ?> <button class="edit-btn" data-section="empresa" data-field="vision_desc" data-target="empresa-vision-desc">✏️</button> <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<!-- Modal de Edición -->
<div id="editModal" class="modal-overlay" style="display: none;">
  <div class="modal-content">
    <h3>Editar Contenido</h3>
    <textarea id="editInput" rows="5"></textarea>
    <div class="modal-buttons">
      <button id="cancelEdit" class="btn-secondary">Cancelar</button>
      <button id="saveEdit" class="btn-primary">Guardar</button>
    </div>
  </div>
</div>

<?php 
// Incluir footer
require_once VIEWS_PATH . 'layouts/footer.php';
?>
