<?php
$nama = $_GET["nama"] ?? "tamu";
?>
<!DOCTYPE html>
<html>
<body>
<h2>Halo, <?= htmlspecialchars($nama) ?>!</h2>
</body>
</html>