<?php

if (is_file(__DIR__ . '/tools/test/from.php')) {
    header('location: tools/test/from.php');
    exit;
}

if (is_file(__DIR__ . '/tools/try/from.php')) {
    header('location: tools/try/from.php');
    exit;
}

header('location: /');