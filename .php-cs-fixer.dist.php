<?php

declare(strict_types=1);

$finder = PhpCsFixer\Finder::create()
    ->ignoreDotFiles(false)
    ->ignoreVCSIgnored(true)
    ->in(__DIR__);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PHP8x4Migration' => true,
        '@PHP8x4Migration:risky' => true,
        '@PSR12' => true,
        // Overrides @PHP8x4Migration default; helps editors that misparsed `return new X()->…`.
        'new_expression_parentheses' => ['use_parentheses' => true],
    ])
    ->setFinder($finder);
