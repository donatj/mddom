<?php

use Corpus\PhpCsFixer\Config;
use PhpCsFixer\Finder;

$config = Config::php7x4();

if( method_exists($config, 'setUnsupportedPhpVersionAllowed') ) {
	$config->setUnsupportedPhpVersionAllowed(true);
}

return $config
	->setRules(array_merge(
		[ '@PHPUnit9x1Migration:risky' => true ],
		$config->getRules(),
	))
	->setFinder(
		Finder::create()
			->in(__DIR__ . '/src')
			->in(__DIR__ . '/test')
			->in(__DIR__ . '/example')
	);
