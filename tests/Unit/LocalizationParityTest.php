<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocalizationParityTest extends TestCase
{
    #[DataProvider('localizedFiles')]
    public function test_locale_contains_every_english_translation_key(string $locale, string $file): void
    {
        $english = $this->flatten(require lang_path("en/{$file}.php"));
        $localized = $this->flatten(require lang_path("{$locale}/{$file}.php"));

        $missingKeys = array_keys(array_diff_key($english, $localized));

        $this->assertSame(
            [],
            $missingKeys,
            sprintf('%s/%s.php is missing: %s', $locale, $file, implode(', ', $missingKeys)),
        );
    }

    public static function localizedFiles(): array
    {
        $cases = [];
        $englishPath = dirname(__DIR__, 2) . '/lang/en/*.php';

        foreach (['mm', 'jp'] as $locale) {
            foreach (glob($englishPath) as $englishFile) {
                $file = pathinfo($englishFile, PATHINFO_FILENAME);
                $cases["{$locale}:{$file}"] = [$locale, $file];
            }
        }

        return $cases;
    }

    private function flatten(array $translations, string $prefix = ''): array
    {
        $flattened = [];

        foreach ($translations as $key => $value) {
            $path = $prefix === '' ? $key : "{$prefix}.{$key}";

            if (is_array($value)) {
                $flattened += $this->flatten($value, $path);
            } else {
                $flattened[$path] = $value;
            }
        }

        return $flattened;
    }
}
