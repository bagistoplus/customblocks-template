<?php

namespace Acme\CustomBlocks\Blocks;

use BagistoPlus\Visual\Blocks\SimpleBlock;
use BagistoPlus\Visual\Settings\Text;

class Hero extends SimpleBlock
{
    protected static string $type = '@customblocks/hero';

    protected static string $view = 'customblocks::blocks.hero';

    public static function settings(): array
    {
        return [
            Text::make('heading', 'Heading')
                ->default('The heading')
        ];
    }
}
