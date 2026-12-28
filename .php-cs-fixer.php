<?php

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
  ->exclude(['vendor', 'cache', 'bin'])
  ->in(__DIR__);

$rules = [
    '@PHP8x1Migration' => true,
    'trailing_comma_in_multiline' => false,
    'use_arrow_functions' => true
];

$config = new Config();

return $config
  ->setUnsupportedPhpVersionAllowed(true)
  ->setRules($rules)
  ->setFinder($finder);
