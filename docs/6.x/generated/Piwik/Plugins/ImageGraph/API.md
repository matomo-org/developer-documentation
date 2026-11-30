<small>Piwik\Plugins\ImageGraph\</small>

API
===

The ImageGraph.get API call lets you generate beautiful static PNG Graphs for any existing Matomo report.

Supported graph types are: line plot, 2D/3D pie chart and vertical bar chart.

A few notes about some of the parameters available:<br/>
- $graphType defines the type of graph plotted, accepted values are: 'evolution', 'verticalBar', 'pie' and '3dPie'<br/>
- $colors accepts a comma delimited list of colors that will overwrite the default Matomo colors <br/>
- you can also customize the width, height, font size, metric being plotted (in case the data contains multiple columns/metrics).

See also <a href='https://developer.matomo.org/api-reference/reporting-api-metadata#static-image-graphs'>How to embed static Image Graphs?</a> for more information.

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

