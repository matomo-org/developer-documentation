<small>Piwik\Container\</small>

Container
=========

The DI container.

Methods
-------

The class defines the following methods:

- [`get()`](#get) &mdash; Returns the entry registered under the given name, such as a class or interface name.
- [`make()`](#make) &mdash; Resolves the entry registered under the given name, such as a class name, without storing the result: a class or factory entry is created again on every call, while an entry set as a value is returned as it is.
- [`has()`](#has) &mdash; Returns whether the container can provide an entry for the given name, as a registered entry or by autowiring a class.
- [`set()`](#set) &mdash; Registers the given value under the given name for [get()](/api-reference/Piwik/Container/Container#get) and [has()](/api-reference/Piwik/Container/Container#has), replacing an existing entry; objects that already received the old value keep it.

<a name="get" id="get"></a>
<a name="get" id="get"></a>
### `get()`

Returns the entry registered under the given name, such as a class or interface name. An existing class without
an entry is created through autowiring; the entry is created once and returned again on later calls.

Throws a NotFoundException if the name is neither an entry nor an existing class or interface, and a
DependencyException if the entry cannot be resolved, e.g. an interface without an entry or a dependency
that is missing or cannot be resolved. This also applies to calls from a factory or a constructor.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       Container entry name.

- *Returns:*  `mixed` &mdash;
    is class-string<T> ? T : mixed) The resolved entry.

<a name="make" id="make"></a>
<a name="make" id="make"></a>
### `make()`

Resolves the entry registered under the given name, such as a class name, without storing the result: a class or
factory entry is created again on every call, while an entry set as a value is returned as it is. For a class,
`$parameters` set its constructor parameters by name.

Throws the same exceptions as [get()](/api-reference/Piwik/Container/Container#get).

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       Container entry name.
    - `$parameters` (`array`) &mdash;
       mixed> $parameters Parameters to use, indexed by parameter name.

- *Returns:*  `mixed` &mdash;
    is class-string<T> ? T : mixed) The resolved entry.

<a name="has" id="has"></a>
<a name="has" id="has"></a>
### `has()`

Returns whether the container can provide an entry for the given name, as a registered entry or by autowiring a
class. `true` does not guarantee that the entry can be created, e.g. if a constructor parameter cannot be
resolved.

#### Signature

-  It accepts the following parameter(s):
    - `$id` (`string`) &mdash;
       Container entry name.
- It returns a `bool` value.

<a name="set" id="set"></a>
<a name="set" id="set"></a>
### `set()`

Registers the given value under the given name for [get()](/api-reference/Piwik/Container/Container#get) and [has()](/api-reference/Piwik/Container/Container#has), replacing an existing entry;
objects that already received the old value keep it. Unless the value is a closure or a PHP-DI definition such
as `\DI\autowire()`, [make()](/api-reference/Piwik/Container/Container#make) keeps using an existing definition of that name.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       Container entry name.
    - `$value` (`mixed`) &mdash;
       The entry value. A closure or a PHP-DI definition such as `\DI\autowire()` is not stored as value but used to create the entry.
- It returns a `void` value.

