<small>Piwik\Plugins\QueuedTracking\Queue\</small>

Lock
====

Methods
-------

The class defines the following methods:

- [`acquireLock()`](#acquirelock) &mdash; Acquires the lock for the given id, unless its key is already locked, even by this object. Inherited from [`Lock`](../../../../Piwik/Concurrency/Lock.md)
- [`isLocked()`](#islocked) &mdash; Returns whether this object still holds its lock: it was acquired, not released, and has not expired or been taken by another lock since. Inherited from [`Lock`](../../../../Piwik/Concurrency/Lock.md)
- [`unlock()`](#unlock) &mdash; Releases the lock if this object still holds it, and does nothing otherwise. Inherited from [`Lock`](../../../../Piwik/Concurrency/Lock.md)
- [`extendLock()`](#extendlock) &mdash; Makes the lock expire the given number of seconds from now, unless another lock has taken its key since. Inherited from [`Lock`](../../../../Piwik/Concurrency/Lock.md)

<a name="acquirelock" id="acquirelock"></a>
<a name="acquireLock" id="acquireLock"></a>
### `acquireLock()`

Acquires the lock for the given id, unless its key is already locked, even by this object.

The key is the namespace followed by the id; above 70 characters, its end is replaced by the MD5 hash of the id.
Acquire one id at a time: a call for another id, even a failed one, can make this object lose track of its
current lock, which then stays locked until its TTL ends.

#### Signature

-  It accepts the following parameter(s):
    - `$id` (`string`|`int`) &mdash;
       The id to lock.
    - `$ttlInSeconds` (`int`) &mdash;
       Seconds until the lock expires; `0` keeps it until [unlock()](/api-reference/Piwik/Plugins/QueuedTracking/Queue/Lock#unlock) is called.

- *Returns:*  `bool` &mdash;
    Whether the lock was acquired.

<a name="islocked" id="islocked"></a>
<a name="isLocked" id="isLocked"></a>
### `isLocked()`

Returns whether this object still holds its lock: it was acquired, not released, and has not expired or been
taken by another lock since.

#### Signature

- It returns a `bool` value.

<a name="unlock" id="unlock"></a>
<a name="unlock" id="unlock"></a>
### `unlock()`

Releases the lock if this object still holds it, and does nothing otherwise.

#### Signature

- It returns a `void` value.

<a name="extendlock" id="extendlock"></a>
<a name="extendLock" id="extendLock"></a>
### `extendLock()`

Makes the lock expire the given number of seconds from now, unless another lock has taken its key since. With the
default MySQL backend, this also renews a lock that already expired.

#### Signature

-  It accepts the following parameter(s):
    - `$ttlInSeconds` (`int`) &mdash;
       Seconds from now until the lock expires.

- *Returns:*  `bool` &mdash;
    Whether the lock was extended; `false` if this object holds no lock, its key has another value, or
             the TTL is not greater than 0.

