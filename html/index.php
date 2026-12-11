<?php
	require_once("befuncs/snips.php");
	require_once("befuncs/db_music.php");
	require_once("befuncs/db_coding.php");
	genUsual("Riedler",['/style/home.css'],"");
?>
<body>
	<main>
		<img id="logo" alt="LMR logo" src="<?=ROOT_RESOURCE?>/misc/lmr1.gif" width="1080" height="1080"/>
		<div class="inset">
			<a href="music" class="btn">Music</a>
			<a href="coding" class="btn">Code</a>
			<a class="btn">About</a>
		</div>
		<aside class="outset">
		</aside>
	</main>
	<?php genFooter(); ?>
</body>
</html>