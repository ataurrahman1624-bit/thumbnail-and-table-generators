<?php
$vidUrl = $_REQUEST['ytUrl'];
$cutUrl = explode("v=", $vidUrl);
$vidId = end($cutUrl);
$api= "https://img.youtube.com/vi/$vidId/maxresdefault.jpg";
echo "<img src='$api'>";