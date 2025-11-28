<?php
require_once "sessions.php";
$ses = new Sessions();
$ses->cerrarSesion();
header("Location: ../../index.php");
