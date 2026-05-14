<?php include 'inc/header.php'; ?>
		<div class="content">
			<h1>Город сегодня</h1>

			<div class="page">
				<div class="sidebar">
					<p><a href="frame/edu.html" target="iFrame">Образование</a>
					<p><a href="frame/trans.html" target="iFrame">Транспорт</a>
					<p><a href="frame/relig.html" target="iFrame">Религия</a>
					<p><a href="frame/cult.html" target="iFrame">Культура</a>
				</div>

				<div class="frame">
					<iframe src="frame/edu.html" height="400" name="iFrame">
					</iframe>
				</div>
			</div>
		</div>
	</div>
<?php include 'inc/footer.php'; ?>