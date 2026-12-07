<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\article\ArticleContentProcessor;

final class ArticleContentProcessorTest extends Unit
{
    public function testPlainTextKeepsTextAndFileLinks(): void
    {
        $html = '<p>Hello <b>world</b></p><div><img src="/source/zyz/r/a.jpg" alt_source_from="rs"></div><p><a href="/source/zyz/r/d.pdf">Doc</a></p>';
        $text = (new ArticleContentProcessor())->plainText($html);
        verify($text)->stringContainsString('Hello world');
        verify($text)->stringContainsString('/source/zyz/r/a.jpg');
        verify($text)->stringContainsString('Doc /source/zyz/r/d.pdf');
        verify($text)->stringNotContainsString('<');
    }

    public function testFilteredDropsInvisibleCharacters(): void
    {
        $out = (new ArticleContentProcessor())->filtered("<p>a\u{200B}b\u{00A0}c\x07</p>");
        verify($out)->equals('<p>ab c</p>');
    }
}
