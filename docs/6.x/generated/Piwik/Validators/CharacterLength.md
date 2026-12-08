<small>Piwik\Validators\</small>

CharacterLength
===============

Validator that fails when a string or number has fewer characters than the minimum or more than the maximum.

Values of other types, including `null` and `false`, are accepted.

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
    - `$min` (`null`|`int`) &mdash;
       The minimum number of characters, or null for no minimum.
    - `$max` (`null`|`int`) &mdash;
       The maximum number of characters, or null for no maximum.

