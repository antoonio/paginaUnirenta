<?php if (!empty($footerScripts) && is_array($footerScripts)): ?>
  <?php foreach ($footerScripts as $script): ?>
    <script src="<?= asset_path($script) ?>" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
