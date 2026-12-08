<small>Piwik\Container\</small>

StaticContainer
===============

Static access to the DI container.

Prefer constructor injection where core creates the class through the container (controllers, API classes,
Tasks, RecordBuilders).

Methods
-------

The class defines the following methods:

- [`get()`](#get) &mdash; Returns the container entry registered under the given name, such as a class or interface name.

<a name="get" id="get"></a>
<a name="get" id="get"></a>
### `get()`

Returns the container entry registered under the given name, such as a class or interface name.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`Piwik\Container\class-string&lt;T&gt;`|`string`) &mdash;
       Container entry name.

- *Returns:*  `Piwik\Container\($name` &mdash;
    is class-string<T> ? T : mixed) The resolved entry.
- It throws one of the following exceptions:
    - `Piwik\Exception\DI\NotFoundException|\Piwik\Exception\DI\DependencyException`

