<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conect = mysqli_connect("localhost", "web", "rotaractpg25");
$bdados = mysqli_select_db($conect, "connectrc");
