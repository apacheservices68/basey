<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_html;

use template\desktop\family\blocks\FamilyBlock;

/**
 * Free HTML (footer, banners). Content is written by backend users, so it is output as is.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyHtml extends FamilyBlock
{
    public $id = 'family_html';
    public $title = '';
    public $html = '';
    public $css_class = '';

    public function params(): array
    {
        return ['title' => 'Title', 'html' => 'HTML', 'css_class' => 'CSS class'];
    }

    protected function renderBlock(): string
    {
        return $this->render('html', ['title' => (string)$this->title, 'html' => (string)$this->html, 'class' => (string)$this->css_class]);
    }
}
