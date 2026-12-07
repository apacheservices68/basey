<?php

declare(strict_types=1);

namespace template\desktop\rawhtml\blocks\raw_html;

use template\desktop\family\blocks\FamilyBlock;

/**
 * Outputs the HTML typed in the backend exactly as it is (a whole page: doctype, head, body).
 * Content is written by backend users, so it is not escaped or wrapped.
 *
 * # 12072026 Reuses the family block contract (params/validate/run) so the page builder form works unchanged.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class RawHtml extends FamilyBlock
{
    public $id = 'raw_html';
    public $html = '';

    public function params(): array
    {
        return ['html' => 'HTML'];
    }

    public function validate(): bool
    {
        parent::validate();
        if (trim((string)$this->html) === '') {
            $this->addError('html', 'HTML is required.');
        }
        return !$this->hasErrors();
    }

    protected function renderBlock(): string
    {
        return $this->render('html', ['html' => $this->withEnv((string)$this->html)]);
    }

    # 12072026 `{{env:PUBLIC_NAME}}` is replaced by the environment value, so ids such as the analytics tag live in .env.
    # Only names starting with PUBLIC_ are readable; a block author must never be able to print a secret.
    private function withEnv(string $html): string
    {
        return (string)preg_replace_callback('/\{\{env:(PUBLIC_[A-Z0-9_]+)\}\}/', static fn (array $m): string => (string)env($m[1], ''), $html);
    }
}
