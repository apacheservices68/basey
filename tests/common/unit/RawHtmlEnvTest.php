<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use template\desktop\rawhtml\blocks\raw_html\RawHtml;

/**
 * `{{env:PUBLIC_*}}` placeholders in Raw HTML blocks: public names are replaced, anything else stays untouched.
 *
 * @author Banh Vinh
 */
class RawHtmlEnvTest extends Unit
{
    public function testOnlyPublicNamesAreReplaced(): void
    {
        putenv('PUBLIC_TEST_ID=G-TEST1');
        putenv('SECRET_TEST=hidden');
        $block = new RawHtml();
        $replace = \Closure::bind(fn (string $h) => $this->withEnv($h), $block, RawHtml::class);
        $this->assertSame('id=G-TEST1;', $replace('id={{env:PUBLIC_TEST_ID}};'));
        $this->assertSame('{{env:SECRET_TEST}}', $replace('{{env:SECRET_TEST}}'));
        $this->assertSame('', $replace('{{env:PUBLIC_NOT_SET_ANYWHERE}}'));
        putenv('PUBLIC_TEST_ID');
        putenv('SECRET_TEST');
    }
}
