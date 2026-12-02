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

$arr3 = [];
$p3 = new Promise;
$p3->then(function ($v) use (&$arr3) { $arr3[] = "a"; });
$p3->then(function ($v) use (&$arr3) { $arr3[] = "b"; });
$p3->resolve(null);
var_dump($arr3 === ["a", "b"]);

$arr4 = [];
$p4 = new Promise;
$p4->then(function ($v) use (&$arr4) { $arr4[] = "firstname:$v"; });
$p4->resolve("Nick");
var_dump($arr4 === ["firstname:Nick"]);
$p4->resolve("Andrew");
$p4->then(function ($v) use (&$arr4) { $arr4[] = "late:$v"; });
var_dump($arr4 === ["firstname:Nick", "late:Nick"]);