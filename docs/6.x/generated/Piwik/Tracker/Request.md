<small>Piwik\Tracker\</small>

Request
=======

The Request object holding the http parameters for this tracking request.

Methods
-------

The class defines the following methods:

- [`getParam()`](#getparam) &mdash; Returns the value of a Tracking API parameter, sanitized and cast to its expected type.
- [`setParam()`](#setparam) &mdash; Sets a request parameter.
- [`getParams()`](#getparams) &mdash; Returns all parameters of the tracking request, not sanitized or cast.
- [`getCurrentTimestamp()`](#getcurrenttimestamp) &mdash; Returns the timestamp the request is tracked with: the custom time (`cdt`/`cdo`) if one was sent and accepted, otherwise the time the request was received.
- [`getIdSite()`](#getidsite) &mdash; Returns the ID of the website the request is tracked for.
- [`getUserAgent()`](#getuseragent) &mdash; Returns the user agent of the visitor, preferring the `ua` parameter over the request header.
- [`getIpString()`](#getipstring) &mdash; Returns the IP address of the visitor: the `cip` parameter if set, which requires an authenticated request (an exception is thrown otherwise), else the IP address of the HTTP request.
- [`setMetadata()`](#setmetadata) &mdash; Set a request metadata value.
- [`getMetadata()`](#getmetadata) &mdash; Get a request metadata value.

<a name="getparam" id="getparam"></a>
<a name="getParam" id="getParam"></a>
### `getParam()`

Returns the value of a Tracking API parameter, sanitized and cast to its expected type. If the parameter is not
set or has the wrong type, its default is usually returned, cast to that type (eg `0.0` instead of `false` for
float parameters).

Only a fixed set of core Tracking API parameters is supported, eg `url`, `urlref`, `action_name`, `cip`, `cdt`,
`uid` and the ecommerce, event, content, site search and performance parameters. An exception is thrown for any
other name, including standard ones that have their own getters, such as `idsite` ([getIdSite()](/api-reference/Piwik/Tracker/Request#getidsite)) or `ua`
([getUserAgent()](/api-reference/Piwik/Tracker/Request#getuseragent)). Use [getParams()](/api-reference/Piwik/Tracker/Request#getparams) to read other parameters; those values are not sanitized.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The parameter name, eg `'url'` or `'action_name'`.

- *Returns:*  `mixed` &mdash;
    The parameter value.

<a name="setparam" id="setparam"></a>
<a name="setParam" id="setParam"></a>
### `setParam()`

Sets a request parameter. Meant to be used in [RequestProcessor::manipulateRequest()](/api-reference/Piwik/Tracker/RequestProcessor#manipulaterequest).

Changing `idsite` usually has no effect on [getIdSite()](/api-reference/Piwik/Tracker/Request#getidsite), as the site is resolved and cached when the
request is created; use the `Tracker.Request.getIdSite` event for that.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The parameter name.
    - `$value` (`mixed`) &mdash;
       The new value.
- It does not return anything or a mixed result.

<a name="getparams" id="getparams"></a>
<a name="getParams" id="getParams"></a>
### `getParams()`

Returns all parameters of the tracking request, not sanitized or cast. Core may have adjusted them, eg filling
`url` from the `Referer` header or replacing 4-byte characters if the database does not use utf8mb4, and
[setParam()](/api-reference/Piwik/Tracker/Request#setparam) changes them too.

#### Signature


- *Returns:*  `Piwik\Tracker\array&lt;string,` &mdash;
    mixed> The request parameters by name.

<a name="getcurrenttimestamp" id="getcurrenttimestamp"></a>
<a name="getCurrentTimestamp" id="getCurrentTimestamp"></a>
### `getCurrentTimestamp()`

Returns the timestamp the request is tracked with: the custom time (`cdt`/`cdo`) if one was sent and accepted,
otherwise the time the request was received. An exception is thrown for a custom time that is not allowed.

#### Signature


- *Returns:*  `int` &mdash;
    The Unix timestamp.

<a name="getidsite" id="getidsite"></a>
<a name="getIdSite" id="getIdSite"></a>
### `getIdSite()`

Returns the ID of the website the request is tracked for. Throws an exception if the ID is invalid or the site
does not exist.

#### Signature


- *Returns:*  `int` &mdash;
    The ID of the website, as validated and possibly changed through the `Tracker.Request.getIdSite`
            event.

<a name="getuseragent" id="getuseragent"></a>
<a name="getUserAgent" id="getUserAgent"></a>
### `getUserAgent()`

Returns the user agent of the visitor, preferring the `ua` parameter over the request header.

#### Signature


- *Returns:*  `string` &mdash;
    The user agent (sanitized), or an empty string if none is available.

<a name="getipstring" id="getipstring"></a>
<a name="getIpString" id="getIpString"></a>
### `getIpString()`

Returns the IP address of the visitor: the `cip` parameter if set, which requires an authenticated request (an
exception is thrown otherwise), else the IP address of the HTTP request.

#### Signature


- *Returns:*  `string` &mdash;
    The IP address.
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception)

<a name="setmetadata" id="setmetadata"></a>
<a name="setMetadata" id="setMetadata"></a>
### `setMetadata()`

Set a request metadata value.

#### Signature

-  It accepts the following parameter(s):
    - `$pluginName` (`string`) &mdash;
       eg, `'Actions'`, `'Goals'`, `'YourPlugin'`
    - `$key` (`string`) &mdash;
       The metadata key.
    - `$value` (`mixed`) &mdash;
       The metadata value.
- It does not return anything or a mixed result.

<a name="getmetadata" id="getmetadata"></a>
<a name="getMetadata" id="getMetadata"></a>
### `getMetadata()`

Get a request metadata value. Returns `null` if none exists.

#### Signature

-  It accepts the following parameter(s):
    - `$pluginName` (`string`) &mdash;
       eg, `'Actions'`, `'Goals'`, `'YourPlugin'`
    - `$key` (`string`) &mdash;
       The metadata key.

- *Returns:*  `mixed` &mdash;
    The metadata value, or null if none is set.

