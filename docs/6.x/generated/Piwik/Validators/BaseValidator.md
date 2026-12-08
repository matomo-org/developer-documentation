<small>Piwik\Validators\</small>

BaseValidator
=============

Base class for validators.

Whether an empty value (`false`, `null`, `''`) passes differs per validator and is stated on each one; add
[NotEmpty](/api-reference/Piwik/Validators/NotEmpty) to require a value.

Methods
-------

The abstract class defines the following methods:

- [`validate()`](#validate) &mdash; The method to validate a value.
- [`check()`](#check) &mdash; Lets you easily check a value against multiple validators.

<a name="validate" id="validate"></a>
<a name="validate" id="validate"></a>
### `validate()`

The method to validate a value. If the value has not an expected format, an instance of
[Exception](/api-reference/Piwik/Validators/Exception) should be thrown.

#### Signature

-  It accepts the following parameter(s):
    - `$value` (`mixed`) &mdash;
       The value to validate.
- It does not return anything or a mixed result.
- It throws one of the following exceptions:
    - [`Piwik\Validators\Exception`](../../Piwik/Validators/Exception.md)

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

