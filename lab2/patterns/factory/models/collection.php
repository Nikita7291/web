<?php
declare(strict_types=1);

namespace Factory\Models;

use Factory\Router;

class Collection extends Router
{
    /** @param list<Router> $items */
    public function __construct(public array $items = [])
    {
    }

    public function render(): string
    {
        $rows = array_map(
            static fn (Router $item): string => '<li>' . $item->render() . '</li>',
            $this->items
        );

        return implode("\n", $rows);
    }
}
