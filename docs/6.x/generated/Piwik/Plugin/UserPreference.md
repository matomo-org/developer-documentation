<small>Piwik\Plugin\</small>

UserPreference
==============

Since Matomo 6.1.0

Base class for a per-user preference stored and read through `UsersManager.setUserPreference` and `UsersManager.getUserPreference`.

Plugins define a preference by adding a class that extends this one to their `UserPreferences` directory. The
class is created through the DI container, so dependencies can be injected into its constructor.
A value that [isValidValue()](/api-reference/Piwik/Plugin/UserPreference#isvalidvalue) does not accept, or that [validate()](/api-reference/Piwik/Plugin/UserPreference#validate) rejects, is not stored. When a
stored value does not match the type, the default value is read instead. Values are not converted to the type.
They are stored by UsersManager and deleted together with the user, not when the defining plugin is uninstalled.

**Example**

    namespace Piwik\Plugins\MyPlugin\UserPreferences;

    class CompactView extends \Piwik\Plugin\UserPreference
    {
        public function getName(): string
        {
            return 'myPluginCompactView';
        }

        public function getType(): ?string
        {
            return \Piwik\Settings\FieldConfig::TYPE_BOOL;
        }
    }

Methods
-------

The abstract class defines the following methods:

- [`getName()`](#getname) &mdash; Returns the name the preference is stored and requested under.
- [`getType()`](#gettype) &mdash; Returns the type of the value, one of the `FieldConfig::TYPE_*` constants, or `null` to accept any value.
- [`getDefaultValue()`](#getdefaultvalue) &mdash; Returns the value used when the user has not stored one, or the stored one does not match the type.
- [`validate()`](#validate) &mdash; Checks a value before it is stored, after it matched the type.
- [`isValidValue()`](#isvalidvalue) &mdash; Returns whether a value matches the preference's type.

<a name="getname" id="getname"></a>
<a name="getName" id="getName"></a>
### `getName()`

Returns the name the preference is stored and requested under. It must not contain an underscore.

#### Signature

- It returns a `string` value.

<a name="gettype" id="gettype"></a>
<a name="getType" id="getType"></a>
### `getType()`

Returns the type of the value, one of the `FieldConfig::TYPE_*` constants, or `null` to accept any value.

#### Signature


- *Returns:*  `string`|`null` &mdash;
    

<a name="getdefaultvalue" id="getdefaultvalue"></a>
<a name="getDefaultValue" id="getDefaultValue"></a>
### `getDefaultValue()`

Returns the value used when the user has not stored one, or the stored one does not match the type.

#### Signature

-  It accepts the following parameter(s):
    - `$userLogin` (`string`) &mdash;
       The user the preference is read for.

- *Returns:*  `mixed` &mdash;
    The default value, or `false` when there is none.

<a name="validate" id="validate"></a>
<a name="validate" id="validate"></a>
### `validate()`

Checks a value before it is stored, after it matched the type. Throw a `Piwik\Http\BadRequestException` to
reject it, so API clients get a 400 error. Stored values are not checked again when they are read.

#### Signature

-  It accepts the following parameter(s):
    - `$value` (`mixed`) &mdash;
       A value that matches the type.
    - `$userLogin` (`string`) &mdash;
       The user the value is stored for, not necessarily the current user.
- It returns a `void` value.

<a name="isvalidvalue" id="isvalidvalue"></a>
<a name="isValidValue" id="isValidValue"></a>
### `isValidValue()`

Returns whether a value matches the preference's type. A string accepts any string or number, an integer
or float any numeric value, and a boolean `true`, `false`, `0`, `1`, `'0'` or `'1'`.

#### Signature

- It is a **finalized** method.
-  It accepts the following parameter(s):
    - `$value` (`mixed`) &mdash;
      
- It returns a `bool` value.

