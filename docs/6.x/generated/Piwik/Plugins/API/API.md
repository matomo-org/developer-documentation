<small>Piwik\Plugins\API\</small>

API
===

This API is the <a href='https://matomo.org/docs/analytics-api/metadata/' rel='noreferrer' target='_blank'>Metadata API</a>: it gives information about all other available APIs methods, as well as providing human readable and more complete outputs than normal API methods.

Some of the information that is returned by the Metadata API:
<ul>
<li>the dynamically generated list of all API methods via "getReportMetadata"</li>
<li>the list of metrics that will be returned by each method, along with their human readable name, via "getDefaultMetrics" and "getDefaultProcessedMetrics"</li>
<li>the list of segments metadata supported by all functions that have a 'segment' parameter</li>
<li>the (truly magic) method "getProcessedReport" will return a human readable version of any other report, and include the processed metrics such as
conversion rate, time on site, etc. which are not directly available in other methods.</li>
<li>the method "getSuggestedValuesForSegment" returns top suggested values for a particular segment. It uses the Live.getLastVisitsDetails API to fetch the most recently used values, and will return the most often used values first.</li>
</ul>
The Metadata API is for example used by the Matomo Mobile App to automatically display all Matomo reports, with translated report & columns names and nicely formatted values.
More information on the <a href='https://matomo.org/docs/analytics-api/metadata/' rel='noreferrer' target='_blank'>Metadata API documentation page</a>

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

