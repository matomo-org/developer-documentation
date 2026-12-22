<small>Piwik\</small>

SettingsPiwik
=============

Contains helper methods that can be used to get common Piwik settings.

Methods
-------

The class defines the following methods:

- [`getPiwikUrl()`](#getpiwikurl) &mdash; Returns the URL to this Piwik instance, eg.
- [`isMatomoInstalled()`](#ismatomoinstalled) &mdash; Returns true if Matomo is installed: the config file exists, contains database settings and no installation is in progress.
- [`isInternetEnabled()`](#isinternetenabled) &mdash; Returns whether outgoing internet connections are enabled (the `enable_internet_features` setting).
- [`isSegmentationEnabled()`](#issegmentationenabled) &mdash; Returns `true` if segmentation is allowed for this user, `false` if otherwise.
- [`isUniqueVisitorsEnabled()`](#isuniquevisitorsenabled) &mdash; Returns true if unique visitors should be processed for the given period type.

<a name="getpiwikurl" id="getpiwikurl"></a>
<a name="getPiwikUrl" id="getPiwikUrl"></a>
### `getPiwikUrl()`

Returns the URL to this Piwik instance, eg. **https://demo.piwik.org/** or **https://example.org/piwik/**.

The stored URL, which CLI requests return, is only updated during a request authenticated as a superuser.

#### Signature


- *Returns:*  `string`|`false` &mdash;
    return false if no value is configured and we are in PHP CLI mode

<a name="ismatomoinstalled" id="ismatomoinstalled"></a>
<a name="isMatomoInstalled" id="isMatomoInstalled"></a>
### `isMatomoInstalled()`

Returns true if Matomo is installed: the config file exists, contains database settings and no installation
is in progress.

#### Signature


- *Returns:*  `bool` &mdash;
    True if Matomo is installed.

<a name="isinternetenabled" id="isinternetenabled"></a>
<a name="isInternetEnabled" id="isInternetEnabled"></a>
### `isInternetEnabled()`

Returns whether outgoing internet connections are enabled (the `enable_internet_features` setting).

Plugins must check it before making outgoing requests.

#### Signature


- *Returns:*  `bool` &mdash;
    True if outgoing connections are enabled.

<a name="issegmentationenabled" id="issegmentationenabled"></a>
<a name="isSegmentationEnabled" id="isSegmentationEnabled"></a>
### `isSegmentationEnabled()`

Returns `true` if segmentation is allowed for this user, `false` if otherwise.

#### Signature

- It returns a `bool` value.

<a name="isuniquevisitorsenabled" id="isuniquevisitorsenabled"></a>
<a name="isUniqueVisitorsEnabled" id="isUniqueVisitorsEnabled"></a>
### `isUniqueVisitorsEnabled()`

Returns true if unique visitors should be processed for the given period type.

Unique visitor processing is controlled by the `[General] enable_processing_unique_visitors_...`
INI config options. By default, unique visitors are processed only for day/week/month periods.

#### Signature

-  It accepts the following parameter(s):
    - `$periodLabel` (`string`) &mdash;
       `"day"`, `"week"`, `"month"`, `"year"` or `"range"`
- It returns a `bool` value.

