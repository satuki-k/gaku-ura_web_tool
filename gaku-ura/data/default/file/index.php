<?php
$f = __DIR__ .'/{GKR_DIR}gaku-ura/main/{DIRNAME}.php';
if (is_file($f)){
	require $f;
	main();
}
