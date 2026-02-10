<?php

$mb_string = "";

$url = "https://example.com/path?key=value&special=0@#$%";
var_dump(urlencode($url));
var_dump(urldecode(urlencode($url)));

$html = '<p>This is "quoted" text & a <a href="#">link</a>.</p>';

var_dump(htmlentities($html));

$encoded = base64_encode("Hello World!");

var_dump(base64_decode($encoded));