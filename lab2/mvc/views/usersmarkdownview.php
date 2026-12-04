<?php
namespace MVC\Views;

class UsersMarkdownView extends MarkdownView
{
    public function render() : string
    {
        $title = $this->decorator->title();
        $lines = array_map(
            fn($user) => "- **{$user->first_name} {$user->last_name}** ({$user->email})",
            $this->decorator->users->collection
        );

        return "# {$title}\n\n" . implode("\n", $lines) . "\n";
    }
}