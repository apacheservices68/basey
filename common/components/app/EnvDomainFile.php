<?php

declare(strict_types=1);

namespace common\components\app;

/**
 * Keeps the `APP_CONFIG_DEFAULT` line of `.env` in step with the App rows saved in the backend,
 * so `.env` stays an up-to-date backup of the domain map (it is what AppRegistry uses when no cache file exists).
 *
 * # 12062026 Only that one line is rewritten, the quoting and every other line are left as they are.
 * # 12062026 Running containers keep the environment they were created with; the file matters on the next (re)create.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class EnvDomainFile
{
    private const VARIABLE = 'APP_CONFIG_DEFAULT';

    public function __construct(private readonly ?string $path)
    {
    }

    # 12062026 Tests get no path unless APP_ENV_FILE points at a temp copy, so they never touch the real `.env`.
    public static function default(): self
    {
        $path = env('APP_ENV_FILE') ?: (defined('YII_ENV_TEST') && YII_ENV_TEST ? null : dirname(__DIR__, 3) . '/.env');
        return new self($path ?: null);
    }

    /**
     * @param string|null $oldDomain host the row had before this save (when it changed)
     */
    public function save(string $slug, ?string $domain, bool $active, ?string $oldDomain = null): void
    {
        $hosts = array_filter([$oldDomain, $domain], static fn ($d) => $d !== null && $d !== '');
        $map = $this->without($this->read(), $hosts);
        if ($active && $domain !== null && $domain !== '' && $slug !== '') {
            $map['http://' . AppRegistry::normalizeHost($domain)] = $slug;
        }
        $this->write($map);
    }

    public function remove(?string $domain): void
    {
        if ($domain !== null && $domain !== '') {
            $this->write($this->without($this->read(), [$domain]));
        }
    }

    /**
     * @return array<string,string> "scheme://host" => slug, in file order
     */
    public function read(): array
    {
        $map = [];
        foreach (explode('|', $this->value()) as $pair) {
            $parts = explode(',', $pair);
            if (count($parts) >= 2 && trim($parts[0]) !== '') {
                $map[trim($parts[0])] = trim($parts[1]);
            }
        }
        return $map;
    }

    private function without(array $map, array $hosts): array
    {
        $hosts = array_map([AppRegistry::class, 'normalizeHost'], $hosts);
        return array_filter($map, static fn ($key) => !in_array(AppRegistry::normalizeHost((string)$key), $hosts, true), ARRAY_FILTER_USE_KEY);
    }

    private function value(): string
    {
        if ($this->path === null || !is_file($this->path)) {
            return '';
        }
        $line = $this->line((string)file_get_contents($this->path));
        return $line === null ? '' : trim(substr($line, strlen(self::VARIABLE) + 1), " \t\"'");
    }

    private function line(string $contents): ?string
    {
        foreach (preg_split('/\R/', $contents) as $line) {
            if (str_starts_with($line, self::VARIABLE . '=')) {
                return $line;
            }
        }
        return null;
    }

    private function write(array $map): void
    {
        if ($this->path === null || !is_file($this->path)) {
            return;
        }
        $pairs = [];
        foreach ($map as $key => $slug) {
            $pairs[] = $key . ',' . $slug;
        }
        $new = self::VARIABLE . '="' . implode('|', $pairs) . '"';
        $contents = (string)file_get_contents($this->path);
        $updated = $this->line($contents) === null
            ? rtrim($contents, "\r\n") . "\n" . $new . "\n"
            : preg_replace('/^' . self::VARIABLE . '=.*$/m', str_replace(['\\', '$'], ['\\\\', '\\$'], $new), $contents, 1);
        # 12062026 Same-directory rename, so a reader never sees a half-written `.env`.
        $tmp = $this->path . '.tmp' . getmypid();
        file_put_contents($tmp, $updated);
        @chmod($tmp, fileperms($this->path) & 0777);
        rename($tmp, $this->path);
    }
}
