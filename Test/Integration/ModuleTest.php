<?php declare(strict_types=1);

namespace LokiCheckout\LoginBeforeOtherSteps\Test\Integration;

use PHPUnit\Framework\TestCase;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\AssertModuleIsEnabled;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\AssertModuleIsRegistered;

class ModuleTest extends TestCase
{
    use AssertModuleIsEnabled;
    use AssertModuleIsRegistered;

    public function testModule(): void
    {
        foreach (['LokiCheckout_LoginBeforeOtherSteps', 'LokiCheckout_Core', 'Magento_Customer'] as $moduleName) {
            $this->assertModuleIsEnabled($moduleName);
            $this->assertModuleIsRegistered($moduleName);
        }
    }
}
