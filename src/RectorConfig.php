<?php

declare(strict_types=1);

namespace fostercommerce\rector;

use Rector\Config\RectorConfig as BaseRectorConfig;
use Rector\Configuration\RectorConfigBuilder;
use Rector\Exception\Configuration\InvalidConfigurationException;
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
				SetList::TYPE_DECLARATION,
			]);
	}
}
