<small>Piwik\Validators\</small>

WhitelistedValue
================

Validator that fails for a value that is not one of the allowed values.

Methods
-------

The class defines the following methods:

- [`validate()`](#validate) &mdash; Validates the given value and throws an exception if it is invalid.
- [`check()`](#check) &mdash; Lets you easily check a value against multiple validators. Inherited from [`BaseValidator`](../../Piwik/Validators/BaseValidator.md)
- [`__construct()`](#__construct)

<a name="validate" id="validate"></a>
<a name="validate" id="validate"></a>
### `validate()`

Validates the given value and throws an exception if it is invalid.

#### Signature

-  It accepts the following parameter(s):
    - `$value` (`mixed`) &mdash;
       The value to validate.
- It does not return anything or a mixed result.

<a name="check" id="check"></a>
<a name="check" id="check"></a>
### `check()`

Lets you easily check a value against multiple validators.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The name/description of the field you want to validate the value for. The name will be prefixed in case there is any error.
    - `$value` (`mixed`) &mdash;
       The value which needs to be tested
    - `$validators` ([`BaseValidator[]`](../../Piwik/Validators/BaseValidator.md)) &mdash;
       The validators to apply, in order.
- It does not return anything or a mixed result.

<a name="__construct" id="__construct"></a>
<a name="__construct" id="__construct"></a>
### `__construct()`

#### Signature

-  It accepts the following parameter(s):
    - `$whitelistedValues` (`array`) &mdash;
       The allowed values.

