# Enforce customer login when finalizing the login-first checkout

- Date: 2026-12-11
- Status: Superseded by 2026-12-12-relax-core-constraint.md

## Context
The `login-first` skin requires visitors to login before they can access the shipping and billing steps. This was only
enforced in the step navigation (plugins on `isAccessable()` of the shipping and billing step, plus the `validate()`
method of the login step). Because the Magento option `checkout/options/guest_checkout` must be enabled for this module,
the finalize action `loki_checkout/index/finalize` did not check whether the customer was logged in. A guest could fill
in the quote via component requests and place an order without logging in, which defeats the purpose of the skin.

`LokiCheckout\LoginBeforeOtherSteps\Util\AllowStep` also used the deprecated `LokiCheckout\Core\Config\Config::getTheme()`
and a hard-coded skin name.

## Decision
- Add `LokiCheckout\LoginBeforeOtherSteps\Validator\LoggedInCustomerValidator` (implementing
  `LokiCheckout\Core\Validator\ValidatorInterface`), which reuses `AllowStep::isStepAllowed()`.
- Register it as `loginBeforeOtherSteps` in the `validators` argument of `LokiCheckout\Core\Controller\Index\Finalize`
  (`etc/frontend/di.xml`), so the order is refused when a guest finalizes with the `login-first` skin.
- `AllowStep` now uses `Config::getSkin()` and a public constant `AllowStep::SKIN = 'login-first'`.

An observer on quote submission was considered, but rejected because it would also block guest orders placed via other
channels (REST, GraphQL, admin) that are not part of this skin.

## Consequences
- Backward compatibility: requires `loki-checkout/magento2-core` `^2.9.2`, the first version in which the `Finalize`
  controller accepts `validators`.
- Configuration, DB schema, DI, events, API: new DI argument item `loginBeforeOtherSteps` on
  `LokiCheckout\Core\Controller\Index\Finalize`; new constant `LokiCheckout\LoginBeforeOtherSteps\Util\AllowStep::SKIN`.
- Behavior: with the `login-first` skin, guests who finalize the checkout are redirected back to the checkout with the
  error "You need to login". Other skins are not affected.
- Guest orders via the Magento REST or GraphQL APIs are still possible, as long as guest checkout is enabled.

## Upgrade notes
Upgrade `loki-checkout/magento2-core` to `2.9.2` or higher together with this module.
