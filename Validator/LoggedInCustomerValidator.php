<?php declare(strict_types=1);

namespace LokiCheckout\LoginBeforeOtherSteps\Validator;

use LokiCheckout\Core\Validator\ValidatorInterface;
use LokiCheckout\LoginBeforeOtherSteps\Util\AllowStep;

class LoggedInCustomerValidator implements ValidatorInterface
{
    public function __construct(
        private readonly AllowStep $allowStep
    ) {
    }

    public function validate(): bool|array
    {
        if ($this->allowStep->isStepAllowed()) {
            return true;
        }

        return [__('You need to login')];
    }
}
