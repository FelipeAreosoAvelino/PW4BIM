<?php
const DB_NAME = "if0_43546280_wda_crud";

define('DB_USER', 'if0_43546280');

define('DB_PASSWORD', 'ibPuw0c5PV');

define('DB_HOST', 'sql104.infinityfree.com');
 
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');
 
if ( !defined('BASEURL') )
	define('BASEURL', '/');
	
if ( !defined('DBAPI') )
	define("DBAPI", ABSPATH . 'inc/database.php');
 
if ( !defined('IMG_DIR') )
	define('IMG_DIR', ABSPATH . 'img/'); // caminho no disco, usado por move_uploaded_file/unlink
 
if ( !defined('IMG_URL') )
	define('IMG_URL', BASEURL . 'img/'); // caminho de URL, usado nos <img src="...">
 
const HEADER_TEMPLATE = ABSPATH . "inc/header.php";
const FOOTER_TEMPLATE = ABSPATH . "inc/footer.php";