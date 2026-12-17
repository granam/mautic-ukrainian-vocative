<?php
namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use MauticPlugin\GranamUkrainianVocativeBundle\Core\DependencyInjection\VocativeServices;
use MauticPlugin\GranamUkrainianVocativeBundle\UkrainianLanguage;

// Without this file Mautic makes a service of every class of the plugin, even of those that are none, and fails.
return static function (ContainerConfigurator $configurator): void {
    VocativeServices::register($configurator, 'uk', UkrainianLanguage::class);
};
