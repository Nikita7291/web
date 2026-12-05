<?php
declare(strict_types=1);

namespace MVC\Views;

use MVC\Decorators\DecoratorFactory;

/** Представление, формирующее ответ в формате Markdown. */
class MarkdownView
{
    public function __construct(private DecoratorFactory $decorator)
    {
    }

    public function render(): string
    {
        return '# ' . $this->decorator->title() . "\n\n"
            . $this->decorator->markdown() . "\n";
    }
}
