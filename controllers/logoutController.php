<?php

echo "ESTOY EN LOGOUT";

session_unset();
session_destroy();

header("Location: index.php?slug=landing");
exit();

?>