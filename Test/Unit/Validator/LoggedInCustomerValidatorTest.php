<?php declare(strict_types=1);

namespace LokiCheckout\LoginBeforeOtherSteps\Test\Unit\Validator;

use LokiCheckout\LoginBeforeOtherSteps\Util\AllowStep;
use LokiCheckout\LoginBeforeOtherSteps\Validator\LoggedInCustomerValidator;
use PHPUnit\Framework\TestCase;

class LoggedInCustomerValidatorTest extends TestCase
{
    public function testValidWhenStepIsAllowed(): void
    {
        $this->assertTrue($this->getValidator(true)->validate());
    }

    public function testErrorWhenStepIsNotAllowed(): void
    {
        $result = $this->getValidator(false)->validate();

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertSame('You need to login', (string)$result[0]);
    }

    private function getValidator(bool $allowed): LoggedInCustomerValidator
    {
        $allowStep = $this->createStub(AllowStep::class);
        $allowStep->method('isStepAllowed')->willReturn($allowed);

        return new LoggedInCustomerValidator($allowStep);
    }
}
