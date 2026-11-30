<small>Piwik\Plugins\Actions\</small>

API
===

The Actions API lets you request reports for all your Visitor Actions: Page URLs, Page titles, Events, Content Tracking, File Downloads and Clicks on external websites.

For example, "getPageTitles" will return all your page titles along with standard <a href='https://matomo.org/docs/analytics-api/reference/#toc-metric-definitions' rel='noreferrer' target='_blank'>Actions metrics</a> for each row.

It is also possible to request data for a specific Page Title with "getPageTitle"
and setting the parameter pageName to the page title you wish to request.
Similarly, you can request metrics for a given Page URL via "getPageUrl", a Download file via "getDownload"
and an outlink via "getOutlink".

Note: pageName, pageUrl, outlinkUrl, downloadUrl parameters must be URL encoded before you call the API.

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

