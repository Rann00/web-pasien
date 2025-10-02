<?php
define('server', 'localhost');
define('username', 'root');
define('password', '');
define('database', 'db_aids');

mysql_connect(server,username,password) or die(mysql_error());
mysql_select_db(database) or die(mysql_error());

?>
