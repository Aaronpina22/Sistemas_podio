<!-- Footer -->
<footer class="main-footer">
  <p id="footer-direccion"><?php echo $contenido['footer']['direccion'] ?? 'Dirección: Calle Principal #123'; ?></p>
  <?php if (isset($esAdmin) && $esAdmin): ?> <button class="edit-btn" data-section="footer" data-field="direccion" data-target="footer-direccion">✏️</button> <?php endif; ?>
  
  <p id="footer-contacto"><?php echo $contenido['footer']['contacto'] ?? 'Contacto: info@sistema.com'; ?></p>
  <?php if (isset($esAdmin) && $esAdmin): ?> <button class="edit-btn" data-section="footer" data-field="contacto" data-target="footer-contacto">✏️</button> <?php endif; ?>

  <p>&copy; <?php echo date("Y"); ?> <span id="footer-copyright"><?php echo $contenido['footer']['copyright'] ?? 'Sistema Institucional. Todos los derechos reservados.'; ?></span></p>
  <?php if (isset($esAdmin) && $esAdmin): ?> <button class="edit-btn" data-section="footer" data-field="copyright" data-target="footer-copyright">✏️</button> <?php endif; ?>
</footer>

<!-- Burbuja flotante -->
<div class="chat-bubble" onclick="toggleChat()">💬</div>

<!-- Panel de mensajes oculto -->
<div class="chat-panel" id="chatPanel">
  <h3>Enviar mensaje</h3>
  <form>
    <input type="text" placeholder="Nombre" required>
    <input type="email" placeholder="Correo" required>
    <textarea placeholder="Mensaje" rows="4" required></textarea>
    <button type="submit">Enviar</button>
  </form>
</div>

<?php if (isset($esAdmin) && $esAdmin): ?>
<script src="<?php echo $this->baseUrl('admin.js'); ?>"></script>
<?php endif; ?>

<script>
function toggleMenu() {
  const nav = document.getElementById("navMenu");
  nav.classList.toggle("active");
}
function toggleChat() {
  const chat = document.getElementById("chatPanel");
  chat.style.display = chat.style.display === "block" ? "none" : "block";
}
</script>

<?php if (isset($extraJS)): ?>
  <?php foreach ($extraJS as $js): ?>
    <script src="<?php echo $this->baseUrl($js); ?>"></script>
  <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
