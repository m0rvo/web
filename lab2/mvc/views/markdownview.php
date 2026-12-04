<?php
namespace MVC\Views;

class MarkdownView extends ViewFactory
{
    public function __construct(protected object $decorator) {}

    public function render() : string
    {
        $title = $this->decorator->title();
        $body = strip_tags($this->decorator->body());

        return "# {$title}\n\n{$body}\n";
    }
}