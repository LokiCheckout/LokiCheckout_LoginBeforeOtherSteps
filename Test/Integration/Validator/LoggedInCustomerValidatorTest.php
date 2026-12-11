<?php declare(strict_types=1);

namespace LokiCheckout\LoginBeforeOtherSteps\Test\Integration\Validator;

use LokiCheckout\Core\Controller\Index\Finalize;
use LokiCheckout\LoginBeforeOtherSteps\Validator\LoggedInCustomerValidator;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\ObjectManager\ConfigInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class LoggedInCustomerValidatorTest extends TestCase
{
    public function testValidatorIsRegisteredWithFinalizeController(): void
    {
        /** @var ConfigInterface $diConfig */
        $diConfig = ObjectManager::getInstance()->get(ConfigInterface::class);
        $arguments = $diConfig->getArguments(Finalize::class);

        $this->assertArrayHasKey('validators', $arguments);
        $this->assertArrayHasKey('loginBeforeOtherSteps', $arguments['validators']);
        $this->assertSame(
            LoggedInCustomerValidator::class,
            $arguments['validators']['loginBeforeOtherSteps']['instance']
        );
    }

    #[ConfigFixture('loki_checkout/general/theme', 'login-first', 'store', 'default')]
    public function testGuestIsRejectedWithLoginFirstSkin(): void
    {
        $result = $this->getValidator()->validate();

        $this->assertIsArray($result);
        $this->assertSame('You need to login', (string)$result[0]);
    }

    #[ConfigFixture('loki_checkout/general/theme', 'default', 'store', 'default')]
    public function testGuestIsAllowedWithDefaultSkin(): void
    {
        $this->assertTrue($this->getValidator()->validate());
    }

    private function getValidator(): LoggedInCustomerValidator
    {
        return ObjectManager::getInstance()->create(LoggedInCustomerValidator::class);
    }
}
