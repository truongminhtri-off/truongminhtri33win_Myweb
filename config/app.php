<?php
$basePath = dirname(str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]));
if (basename($basePath) === "admin") $basePath = dirname($basePath);
define("BASE_URL", rtrim($basePath, "/"));
define("PROJECT_ROOT", dirname(__DIR__));
