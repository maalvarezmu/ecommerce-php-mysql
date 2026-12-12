<div class="register-user">
  <h1>Crea una nueva categoría</h1>
  <?php

  use Helpers\Utils; ?>
  <form action="../../category/save" method="POST">
    <?php if (isset($_SESSION["create-category"])) : ?>
      <?php if ($_SESSION["create-category"] != "complete") : ?>
        <div class="alerta alerta-error">Registro fallido</div>
      <?php endif; ?>
    <?php endif; ?>
    <label for="name">Nombre</label>
    <?php Utils::showError("create-category-name") ?>
    <input type="text" name="name" id="name" required>
    <input type="submit" value="Crear">
  </form>
  <?php Utils::deleteSession("errors") ?>
  <?php Utils::deleteSession("create-category") ?>
  <?php unset($_SESSION["create-category"]) ?>

</div>
