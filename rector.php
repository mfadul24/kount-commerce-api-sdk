<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector;
use Rector\Php71\Rector\FuncCall\RemoveExtraParametersRector;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests'])
    ->withRootFiles()
    ->withImportNames(importShortClasses: false, removeUnusedImports: true)
    ->withPhpSets(php83: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        privatization: true,
        instanceOf: true,
        earlyReturn: true,
    )
    // The legacy Inquiry `never` methods keep their original RIS parameter
    // signatures so old call sites (and the tests exercising them) still
    // type-check while the bodies throw UnsupportedFeatureException; keep that
    // intent intact against both the src signatures and the test call sites.
    ->withSkip([
        RemoveUnusedPublicMethodParameterRector::class => [
            __DIR__ . '/src/Legacy/Inquiry.php',
        ],
        RemoveExtraParametersRector::class => [
            __DIR__ . '/tests/Unit/Legacy/InquiryTest.php',
        ],
    ]);
