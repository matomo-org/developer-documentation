<small>Piwik\Exception\</small>

UnexpectedWebsiteFoundException
===============================

Exception for a website (idSite) that does not exist or was not expected.

Methods
-------

The class defines the following methods:

- [`__construct()`](#__construct)

<a name="__construct" id="__construct"></a>
<a name="__construct" id="__construct"></a>
### `__construct()`

#### Signature

-  It accepts the following parameter(s):
    - `$message` (`string`) &mdash;
       The error message.
    - `$code` (`int`) &mdash;
       The HTTP status code to respond with.
    - `$previous` ([`Throwable`](http://php.net/class.Throwable)|`null`) &mdash;
       The previous exception, if any.

