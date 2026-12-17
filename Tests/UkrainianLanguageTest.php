<?php
namespace MauticPlugin\GranamUkrainianVocativeBundle\Tests;

use MauticPlugin\GranamUkrainianVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamUkrainianVocativeBundle\UkrainianLanguage;
use PHPUnit\Framework\TestCase;

class UkrainianLanguageTest extends TestCase
{
    /**
     * @test
     * @dataProvider provideName
     */
    public function Name_is_converted(string $name, string $vocative, ?Gender $gender): void
    {
        $language = new UkrainianLanguage();
        self::assertSame($vocative, $language->toVocative($name));
        self::assertSame($gender, $language->getGender($name));
    }

    /** @return array<array{string, string, Gender|null}> */
    public static function provideName(): array
    {
        return [
            ['Олександр', 'Олександре', Gender::Male],
            ['Оксана', 'Оксано', Gender::Female],
            ['Оксана Любомирівна', 'Оксано Любомирівно', Gender::Female],
            ['ОЛЕКСАНДР', 'ОЛЕКСАНДРЕ', Gender::Male],
            ['Шановний пан', 'Шановний пане', Gender::Male],
            ['Друг', 'Друже', Gender::Male],
            ['Oleksandr', 'Oleksandr', null],
            ['Marek', 'Marek', null],
            'no letter, so the alias for an empty name is used' => ['123', '', null],
            ['-', '', null],
            ['Сава', 'Саво', Gender::Male],
            ['пані Олена', 'пані Олено', Gender::Female],
        ];
    }
}
