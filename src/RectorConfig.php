<?php

declare(strict_types=1);

namespace fostercommerce\rector;

use Rector\CodingStyle\Rector\Encapsed\EncapsedStringsToSprintfRector;
use Rector\Config\RectorConfig as BaseRectorConfig;
use Rector\Configuration\RectorConfigBuilder;
use Rector\Exception\Configuration\InvalidConfigurationException;
use Rector\Naming\Rector\Assign\RenameVariableToMatchMethodCallReturnTypeRector;
use Rector\Naming\Rector\ClassMethod\RenameParamToMatchTypeRector;
use Rector\Naming\Rector\ClassMethod\RenameVariableToMatchNewTypeRector;
use Rector\Set\ValueObject\SetList;

class RectorConfig
{
    /**
     * @throws InvalidConfigurationException
     */
    public static function configure(): RectorConfigBuilder
    {
        return BaseRectorConfig::configure()
            ->withParallel()
            ->withPhpSets()
            ->withSets([
                SetList::CODE_QUALITY,
                SetList::CODING_STYLE,
                SetList::DEAD_CODE,
                SetList::STRICT_BOOLEANS,
                SetList::NAMING,
                SetList::TYPE_DECLARATION,
                SetList::EARLY_RETURN,
                SetList::INSTANCEOF,
            ])
            ->withSkip([
                EncapsedStringsToSprintfRector::class,
                RenameParamToMatchTypeRector::class,
                RenameVariableToMatchNewTypeRector::class,
                RenameVariableToMatchMethodCallReturnTypeRector::class,
            ]);
    }
}
