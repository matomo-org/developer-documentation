<small>Piwik\Concurrency\</small>

LockFactory
===========

Creates [Lock](/api-reference/Piwik/Concurrency/Lock) instances that store their locks in the configured lock backend.

Methods
-------

The class defines the following methods:

- [`create()`](#create) &mdash; Creates a lock for the given namespace, which [Lock::acquireLock()](/api-reference/Piwik/Concurrency/Lock#acquirelock) puts in front of each id to form the lock's key.

<a name="create" id="create"></a>
<a name="create" id="create"></a>
### `create()`

Creates a lock for the given namespace, which [Lock::acquireLock()](/api-reference/Piwik/Concurrency/Lock#acquirelock) puts in front of each id to form the
lock's key. Use a namespace that starts with your plugin's name.

Throws an `InvalidArgumentException` if the namespace is longer than 38 characters.

#### Signature

-  It accepts the following parameter(s):
    - `$namespace` (`string`) &mdash;
       The namespace of the lock, at most 38 characters.

- *Returns:*  [`Lock`](../../Piwik/Concurrency/Lock.md) &mdash;
    A lock that holds no lock yet.

