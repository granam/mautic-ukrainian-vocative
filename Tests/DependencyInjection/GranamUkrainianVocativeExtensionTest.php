<?php
namespace MauticPlugin\GranamUkrainianVocativeBundle\Tests\DependencyInjection;

use Mautic\CoreBundle\Event\TokenReplacementEvent;
use Mautic\CoreBundle\Helper\CoreParametersHelper;
use Mautic\DynamicContentBundle\DynamicContentEvents;
use Mautic\EmailBundle\EmailEvents;
use Mautic\EmailBundle\Event\EmailSendEvent;
use MauticPlugin\GranamUkrainianVocativeBundle\GranamUkrainianVocativeBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\EventDispatcher\DependencyInjection\RegisterListenersPass;
use Symfony\Component\EventDispatcher\EventDispatcher;

class GranamUkrainianVocativeExtensionTest extends TestCase
{
    /**
     * @test
     */
    public function Bundle_converts_names_in_mautic_events(): void
    {
        $dispatcher = $this->createContainer()->get('event_dispatcher');
        self::assertInstanceOf(EventDispatcher::class, $dispatcher);

        $dynamicContent = new TokenReplacementEvent('Привіт, [Олександр|vocative]! [Оксана|vocative_uk(Шановний пан,Шановна пані)]');
        $dispatcher->dispatch($dynamicContent, DynamicContentEvents::TOKEN_REPLACEMENT);
        self::assertSame('Привіт, Олександре! Шановна пані', $dynamicContent->getContent());

        $email = new EmailSendEvent(null, ['content' => 'Привіт, [&#1052;&#1072;&#1088;&#1110;&#1103;|vocative]!']);
        $dispatcher->dispatch($email, EmailEvents::EMAIL_ON_SEND);
        self::assertSame('Привіт, Маріє!', $email->getContent(true));
    }

    private function createContainer(): ContainerBuilder
    {
        $extension = (new GranamUkrainianVocativeBundle())->getContainerExtension();
        self::assertNotNull($extension, 'Mautic would not find the services');
        $container = new ContainerBuilder();
        $container->register('event_dispatcher', EventDispatcher::class)->setPublic(true);
        $container->register('mautic.helper.core_parameters', CoreParametersHelper::class)->setSynthetic(true);
        $container->addCompilerPass(new RegisterListenersPass());
        $container->registerExtension($extension);
        $container->loadFromExtension($extension->getAlias());
        $container->compile();
        $container->set('mautic.helper.core_parameters', $this->createMock(CoreParametersHelper::class));

        return $container;
    }
}
