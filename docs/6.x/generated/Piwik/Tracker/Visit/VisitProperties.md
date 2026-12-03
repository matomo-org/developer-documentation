<small>Piwik\Tracker\Visit\</small>

VisitProperties
===============

Holds temporary data for tracking requests.

Methods
-------

The class defines the following methods:

- [`getProperty()`](#getproperty) &mdash; Returns a visit property, or `null` if none is set.
- [`setProperty()`](#setproperty) &mdash; Sets a visit property.

<a name="getproperty" id="getproperty"></a>
<a name="getProperty" id="getProperty"></a>
### `getProperty()`

Returns a visit property, or `null` if none is set.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The property name.

- *Returns:*  `mixed` &mdash;
    The property value, or null if none is set.

<a name="setproperty" id="setproperty"></a>
<a name="setProperty" id="setProperty"></a>
### `setProperty()`

Sets a visit property.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The property name.
    - `$value` (`mixed`) &mdash;
       The property value.
- It returns a `void` value.

