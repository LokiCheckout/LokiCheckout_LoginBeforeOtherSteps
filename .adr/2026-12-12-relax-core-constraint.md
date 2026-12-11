# Relax the loki-checkout/magento2-core constraint to ^2.4

- Date: 2026-12-12
- Status: Accepted
- Supersedes: 2026-12-11-enforce-login-on-finalize.md

## Context
The login enforcement on finalizing the checkout raised the requirement on `loki-checkout/magento2-core` to `^2.9.2`,
the first version in which `LokiCheckout\Core\Controller\Index\Finalize` accepts a `validators` argument. That Core
version is not released yet, so this module could not be installed at all.

## Decision
Lower the requirement to `^2.4`, the oldest Core version that provides everything this module calls directly:
`LokiCheckout\Core\Config\Config::getSkin()` (used by `LokiCheckout\LoginBeforeOtherSteps\Util\AllowStep`) and
`LokiCheckout\Core\Validator\ValidatorInterface::validate(): bool|array` (implemented by
`LokiCheckout\LoginBeforeOtherSteps\Validator\LoggedInCustomerValidator`). The `validators` DI argument on `Finalize`
stays in `etc/frontend/di.xml`.

## Consequences
- Backward compatibility: the module installs again with Core `2.4.0` up to the latest `2.x` release.
- Configuration, DB schema, DI, events, API: unchanged.
- Behavior: with Core older than `2.9.2`, the `Finalize` controller has no `validators` argument and Magento ignores the
  DI item `loginBeforeOtherSteps`. Login is then only enforced through the step navigation, as before the login
  enforcement on finalize was added. With Core `2.9.2` or higher, guests who finalize with the `login-first` skin are
  refused.

## Upgrade notes
Upgrade `loki-checkout/magento2-core` to `2.9.2` or higher, once available, to enforce the login when finalizing the
checkout.
