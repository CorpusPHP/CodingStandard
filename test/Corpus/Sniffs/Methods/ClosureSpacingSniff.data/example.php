<?php

$a = function( $foo ){};

$b = function
($foo) {

};

$c = fn( $bar, $baz ) => 10;

fn	( $bar, $baz ) => 10;

function     ( $bar, $baz ) {
};

$d = function (
	$bar,
	$baz
) {
};

$e = function(
	$bar
) {
};

$f = fn  (
	$bar
) => 10;

$g = function &(
	$bar
) {
};
