<?php

declare(strict_types=1);

namespace Tests\Stubs;

use Illuminate\Contracts\Translation\Translator;

final class FakeTranslator implements Translator
{
    /** @var array<string, array<string, mixed>> */
    private array $lines = [];

    /** @var list<string|null> */
    public array $requestedLocales = [];

    public function __construct(
        private string $locale = 'en',
    ) {
    }

    public function addLine(string $key, mixed $value, ?string $locale = null): self
    {
        $this->lines[$locale ?? $this->locale][$key] = $value;
        return $this;
    }

    /**
     * @param string $key
     * @param array<string,string> $replace
     * @param string|null $locale
     *
     * @return mixed
     */
    public function get($key, array $replace = [], $locale = null)
    {
        $this->requestedLocales[] = $locale;

        return $this->lines[$locale ?? $this->locale][$key] ?? $key;
    }

    /**
     * @param string $key
     * @param int $number
     * @param array<string,string> $replace
     * @param string|null $locale
     */
    public function choice($key, $number, array $replace = [], $locale = null)
    {
        $line = $this->get($key, $replace, $locale);

        return is_string($line) ? $line : $key;
    }

    public function getLocale()
    {
        return $this->locale;
    }

    /**
     * @param string $locale
     */
    public function setLocale($locale)
    {
        $this->locale = $locale;
    }
}
