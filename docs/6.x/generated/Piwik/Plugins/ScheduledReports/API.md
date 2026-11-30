<small>Piwik\Plugins\ScheduledReports\</small>

API
===

The ScheduledReports API lets you manage Scheduled Email reports, as well as generate, download or email any existing report.

"generateReport" will generate the requested report (for a specific date range, website and in the requested language).
"sendReport" will send the report by email to the recipients specified for this report.

You can also get the list of all existing reports via "getReports", create new reports via "addReport",
or manage existing reports with "updateReport" and "deleteReport".
See also the documentation about <a href='https://matomo.org/docs/email-reports/' rel='noreferrer' target='_blank'>Scheduled Email reports</a> in Matomo.

Methods
-------

The class defines the following methods:

- [`getInstance()`](#getinstance) &mdash; Returns the singleton instance for the derived class. Inherited from [`API`](../../../Piwik/Plugin/API.md)
- [`confirmCurrentUserPassword()`](#confirmcurrentuserpassword) &mdash; Verifies that the given password matches the current user's password, and throws if it is empty or wrong. Inherited from [`API`](../../../Piwik/Plugin/API.md)

<a name="getinstance" id="getinstance"></a>
<a name="getInstance" id="getInstance"></a>
### `getInstance()`

Returns the singleton instance for the derived class. If the singleton instance
has not been created, this method will create it.

#### Signature

- It returns a [`API`](../../../Piwik/Plugin/API.md) value.

<a name="confirmcurrentuserpassword" id="confirmcurrentuserpassword"></a>
<a name="confirmCurrentUserPassword" id="confirmCurrentUserPassword"></a>
### `confirmCurrentUserPassword()`

Verifies that the given password matches the current user's password, and throws if it is empty or wrong.

Does nothing when the `Login.userRequiresPasswordConfirmation` event disables the confirmation for the user.

#### Signature

-  It accepts the following parameter(s):
    - `$passwordConfirmation` (`string`) &mdash;
       The password entered by the user.
- It does not return anything or a mixed result.
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception)

