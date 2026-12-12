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
			<a href="//cuties.zip"><img aria-hidden src="//cuties.zip/static/88x31.png" width="88" height="31" class="pixel"></a>
			<div class="outset__wrapper">
				<svg class="imagemap" viewBox="0 0 238 106">
					<image class="pixel" aria-hidden href="//ring.acab.dev/img/webring-2x.gif"/>
					<a alt="A previous track button" title="Previous!" href="//ring.acab.dev/prev/1mz0k8mgat">
						<path d="M24 86H68V52H24z"/>
					</a>
					<a alt="A shuffle button!" title="Surprise me~" href="//ring.acab.dev/rand/1mz0k8mgat">
						<path d="M74 86H118V52H74z"/>
					</a>
					<a alt="A next track button" title="Next!" href="//ring.acab.dev/next/1mz0k8mgat">
						<path d="M124 86H168V52H124z"/>
					</a>
					<a alt="A glider!" title="So, what is this webring thing about again?" href="//ring.acab.dev/">
						<path d="M176 50H216V90H176z"/>
					</a>
				</svg>
				<div class="outset"></div>
			</div>
			
			<hr/>
			
			<img src="<?=ROOT_RESOURCE?>/misc/Riedler_88x31.gif" width="88" height="31" class="pixel"/>
			<a href="//lili.lgbt">
				<img src="//lili.lgbt/88x31/Lili.gif" width="88" height="31" class="pixel"/>
			</a>
			<a href="//sdomi.pl">
				<img src="//sdomi.pl/img/button.bmp" width="88" height="31" class="pixel"/>
			</a>
			<a href="//beta.servfail.network/">
				<img src="//beta.servfail.network/servfail-88_31.png" width="88" height="31" class="pixel"/>
				</a>
			<a href="https://filmroellchen.eu/">
				<img src="https://filmroellchen.eu/img/kleines_filmroellchen.png" width="88" height="31"/>
			</a>
		</aside>
	</main>
	<?php genFooter(); ?>
</body>
</html>