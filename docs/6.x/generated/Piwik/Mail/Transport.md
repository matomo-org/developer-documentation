<small>Piwik\Mail\</small>

Transport
=========

Sends mails.

Methods
-------

The class defines the following methods:

- [`send()`](#send) &mdash; Sends the given mail.

<a name="send" id="send"></a>
<a name="send" id="send"></a>
### `send()`

Sends the given mail. Throws an exception if the mail could not be sent.

#### Signature

-  It accepts the following parameter(s):
    - `$mail` ([`Mail`](../../Piwik/Mail.md)) &mdash;
       The mail to send.

- *Returns:*  `bool` &mdash;
    True if the mail was sent.

