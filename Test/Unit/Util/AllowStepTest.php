<?php declare(strict_types=1);

namespace LokiCheckout\LoginBeforeOtherSteps\Test\Unit\Util;

use LokiCheckout\Core\Config\Config;
use LokiCheckout\LoginBeforeOtherSteps\Util\AllowStep;
use Magento\Customer\Model\Session as CustomerSession;
use PHPUnit\Framework\TestCase;

class AllowStepTest extends TestCase
{
    public function testAllowedWithOtherSkin(): void
    {
        $this->assertTrue($this->getAllowStep('default', false)->isStepAllowed());
        $this->assertTrue($this->getAllowStep('onestep', true)->isStepAllowed());
    }

    public function testNotAllowedForGuestWithLoginFirstSkin(): void
    {
        $this->assertFalse($this->getAllowStep(AllowStep::SKIN, false)->isStepAllowed());
    }

    public function testAllowedForCustomerWithLoginFirstSkin(): void
    {
        $this->assertTrue($this->getAllowStep(AllowStep::SKIN, true)->isStepAllowed());
    }

    private function getAllowStep(string $skin, bool $loggedIn): AllowStep
    {
        $config = $this->createStub(Config::class);
        $config->method('getSkin')->willReturn($skin);

        $customerSession = $this->createStub(CustomerSession::class);
        $customerSession->method('isLoggedIn')->willReturn($loggedIn);

        return new AllowStep($config, $customerSession);
    }
}
