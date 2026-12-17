<?php
namespace MauticPlugin\GranamUkrainianVocativeBundle;

use MauticPlugin\GranamUkrainianVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamUkrainianVocativeBundle\Core\Language\Language;
use MauticPlugin\GranamUkrainianVocativeBundle\Library\Gender as UkrainianGender;
use MauticPlugin\GranamUkrainianVocativeBundle\Library\UkrainianName;

class UkrainianLanguage implements Language
{
    private readonly UkrainianName $ukrainianName;

    public function __construct()
    {
        $this->ukrainianName = new UkrainianName();
    }

    public function toVocative(string $name): string
    {
        return \preg_match('~\p{L}~u', $name) === 1 ? $this->ukrainianName->vocative($name) : '';
    }

    public function getGender(string $name): ?Gender
    {
        return match ($this->ukrainianName->gender($name)) {
            UkrainianGender::Masculine => Gender::Male,
            UkrainianGender::Feminine => Gender::Female,
            null => null,
        };
    }
}
