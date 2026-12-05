<?php
declare(strict_types=1);

namespace Factory\Models;

use Factory\Router;

class Collection extends Router
{
    /** @param list<Router> $collection */
    public function __construct(public array $collection = [])
    {
    }

    public function render(): string
    {
        $rows = array_map(
            static fn (Router $item): string => '<li>' . $item->render() . '</li>',
            $this->collection
        );

        return implode("\n", $rows);
    }
}
