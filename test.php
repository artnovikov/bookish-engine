<?php

require_once __DIR__ . "/promise.php";

$var1 = null;
$p1 = new Promise;
$p1->resolve("Hello, world!");
$p1->then(function ($v) use (&$var1) { $var1 = $v; });
var_dump($var1 === "Hello, world!");

$var2 = null;
$p2 = new Promise;
$p2->then(function ($v) use (&$var2) { $var2 = $v; });
$p2->resolve("Hello, world!");
var_dump($var2 === "Hello, world!");