<script src="assets/js/admin.js"></script>
<?php
if (!isset($page_js_files) || !is_array($page_js_files)) {
	$page_js_files = [];
}
foreach ($page_js_files as $js_file):
	$js_path = 'assets/' . ltrim((string)$js_file, '/');
?>
<script src="<?php echo htmlspecialchars($js_path, ENT_QUOTES, 'UTF-8'); ?>"></script>
<?php endforeach; ?>
</body>
</html>
