<?php
namespace MVC\Views;

class UserMarkdownView extends MarkdownView
{
    public function render() : string
    {
        $user = $this->decorator->user;

        return "# {$user->first_name} {$user->last_name}\n\n- **Email:** {$user->email}\n";
    }
}