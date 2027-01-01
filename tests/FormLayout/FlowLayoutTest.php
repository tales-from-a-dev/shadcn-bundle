<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Flow\Type\NavigatorFlowType;
use Symfony\Component\Form\FormView;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\FlowDemoType;

final class FlowLayoutTest extends AbstractShadcnLayoutTestCase
{
    protected function setUp(): void
    {
        if (!class_exists(NavigatorFlowType::class)) {
            $this->markTestSkipped('The form flows require symfony/form 7.4 or higher.');
        }

        parent::setUp();
    }

    public function testButtonsAreOnOneRow(): void
    {
        $view = $this->createFlowView('second');

        $html = $this->renderWidget($view['navigator']);

        $this->assertMatchesXpath($html, '/div[@id="name_navigator"][@data-slot="navigator"][count(./div[@data-slot="field"]/button)=3]');
        $this->assertClasses($html, '/div', ['flex', 'flex-row']);
        $this->assertClasses($html, '/div/div[./button[@id="name_navigator_next"]]', ['w-auto'], ['w-full']);
    }

    public function testVariants(): void
    {
        $view = $this->createFlowView('second');

        $html = $this->renderWidget($view['navigator']);

        $this->assertClasses($html, '//button[@id="name_navigator_previous"]', ['border-border', 'bg-background'], ['bg-primary']);
        $this->assertClasses($html, '//button[@id="name_navigator_next"]', ['bg-primary']);
        $this->assertClasses($html, '//button[@id="name_navigator_reset"]', ['border-transparent', 'hover:bg-muted'], ['bg-primary', 'bg-background']);
    }

    public function testFinishIsPrimary(): void
    {
        $view = $this->createFlowView('third');

        $html = $this->renderWidget($view['navigator']);

        $this->assertClasses($html, '//button[@id="name_navigator_finish"]', ['bg-primary']);
    }

    public function testButtonAlreadyRenderedIsSkipped(): void
    {
        $view = $this->createFlowView('second');
        $this->renderWidget($view['navigator']['next']);

        $html = $this->renderWidget($view['navigator']);

        $this->assertMatchesXpath($html, '/div[count(.//button)=2][.//button[@id="name_navigator_previous"]][.//button[@id="name_navigator_reset"]]');
    }

    public function testCustomOptions(): void
    {
        $view = $this->createFlowView('second', [
            'navigator_options' => ['attr' => ['class' => 'justify-end']],
            'reset_options' => ['button_variant' => 'destructive', 'row_attr' => ['class' => 'ms-auto']],
        ]);

        $html = $this->renderWidget($view['navigator']);

        $this->assertClasses($html, '/div', ['flex-row', 'justify-end']);
        $this->assertClasses($html, '/div/div[./button[@id="name_navigator_reset"]]', ['w-auto', 'ms-auto']);
        $this->assertClasses($html, '//button[@id="name_navigator_reset"]', ['text-destructive']);
    }

    /**
     * @param array<string, mixed> $options
     */
    private function createFlowView(string $step, array $options = []): FormView
    {
        return $this->factory->createNamed('name', FlowDemoType::class, ['step' => $step], $options)->getStepForm()->createView();
    }
}
