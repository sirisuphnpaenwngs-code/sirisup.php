<?php
// week4.php - Multiplication table and addition form
$multResult = '';
$sumResult = '';
$multNum = isset($_POST['mult_num']) ? trim($_POST['mult_num']) : '';
$addA = isset($_POST['add_a']) ? trim($_POST['add_a']) : '';
$addB = isset($_POST['add_b']) ? trim($_POST['add_b']) : '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (isset($_POST['action']) && $_POST['action'] === 'mult') {
		if ($multNum === '' || !is_numeric($multNum)) {
			$errors[] = 'กรุณาป้อนตัวเลขที่ถูกต้องสำหรับสูตรคูณ';
		} else {
			$n = (int)$multNum;
			$rows = [];
			for ($i = 1; $i <= 12; $i++) {
				$rows[] = "$n × $i = " . ($n * $i);
			}
			$multResult = $rows;
		}
	}

	if (isset($_POST['action']) && $_POST['action'] === 'add') {
		if ($addA === '' || $addB === '' || !is_numeric($addA) || !is_numeric($addB)) {
			$errors[] = 'กรุณาป้อนตัวเลขสองตัวสำหรับการบวก';
		} else {
			$sumResult = $addA + $addB;
		}
	}
}
?>
<!doctype html>
<html lang="th">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Week4 - สูตรคูณและการบวก</title>
	<style>
		body { font-family: Arial, sans-serif; max-width:800px; margin:20px auto; padding:0 16px; }
		.card { border:1px solid #ddd; padding:16px; margin-bottom:16px; border-radius:6px; }
		label{display:block;margin-bottom:8px}
		input[type="number"]{padding:6px;width:160px}
		button{padding:8px 12px}
		.result{background:#f8f8f8;padding:10px;margin-top:10px;border-radius:4px}
		ul{margin:8px 0;padding-left:20px}
		.errors{color:#b00020}
	</style>
</head>
<body>
	<h1>สูตรคูณ และ การบวก</h1>

	<?php if (!empty($errors)): ?>
		<div class="errors card">
			<strong>ข้อผิดพลาด:</strong>
			<ul>
				<?php foreach ($errors as $e): ?>
					<li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<div class="card">
		<h2>1) ป้อนตัวเลขแล้วแสดงสูตรคูณ</h2>
		<form method="post">
			<label>ตัวเลขสำหรับสูตรคูณ
				<input type="number" name="mult_num" value="<?php echo htmlspecialchars($multNum); ?>" required>
			</label>
			<input type="hidden" name="action" value="mult">
			<button type="submit">แสดงสูตรคูณ</button>
		</form>

		<?php if ($multResult): ?>
			<div class="result">
				<strong>ผลลัพธ์สูตรคูณของ <?php echo (int)$multNum; ?></strong>
				<ul>
					<?php foreach ($multResult as $line): ?>
						<li><?php echo htmlspecialchars($line); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>

	<div class="card">
		<h2>2) ป้อนตัวเลข 2 ตัวเพื่อนำไปบวกกัน</h2>
		<form method="post">
			<label>ตัวแรก
				<input type="number" name="add_a" value="<?php echo htmlspecialchars($addA); ?>" required>
			</label>
			<label>ตัวที่สอง
				<input type="number" name="add_b" value="<?php echo htmlspecialchars($addB); ?>" required>
			</label>
			<input type="hidden" name="action" value="add">
			<button type="submit">บวก</button>
		</form>

		<?php if ($sumResult !== ''): ?>
			<div class="result">
				<strong>ผลลัพธ์การบวก:</strong>
				<div><?php echo htmlspecialchars($addA); ?> + <?php echo htmlspecialchars($addB); ?> = <?php echo htmlspecialchars($sumResult); ?></div>
			</div>
		<?php endif; ?>
	</div>

</body>
</html>

