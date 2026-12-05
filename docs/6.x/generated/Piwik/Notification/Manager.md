<small>Piwik\Notification\</small>

Manager
=======

Posts and removes UI notifications (see [Notification](/api-reference/Piwik/Notification) to learn more).

Methods
-------

The class defines the following methods:

- [`notify()`](#notify) &mdash; Posts a notification that will be shown in Piwik's status bar.
- [`cancel()`](#cancel) &mdash; Removes a posted notification by ID.

<a name="notify" id="notify"></a>
<a name="notify" id="notify"></a>
### `notify()`

Posts a notification that will be shown in Piwik's status bar. If a notification with the same ID
has been posted and has not been closed/removed, it will be replaced with `$notification`. If
`$notification` has already expired, the earlier one is removed and nothing is posted.

#### Signature

-  It accepts the following parameter(s):
    - `$id` (`string`) &mdash;
       A unique identifier for this notification. The ID must be a valid HTML element ID. It can only contain alphanumeric characters (underscores can be used).
    - `$notification` ([`Notification`](../../Piwik/Notification.md)) &mdash;
       The notification to post.

- *Returns:*  `bool` &mdash;
    true if the notification was added, false if it was ignored because there were too many
                  pending ones or it has expired.

<a name="cancel" id="cancel"></a>
<a name="cancel" id="cancel"></a>
### `cancel()`

Removes a posted notification by ID.

#### Signature

-  It accepts the following parameter(s):
    - `$id` (`string`) &mdash;
       The notification ID, see [notify()](/api-reference/Piwik/Notification/Manager#notify).
- It returns a `void` value.

