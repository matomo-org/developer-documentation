<small>Piwik\Tracker\</small>

Cache
=====

Simple cache mechanism used in Tracker to avoid requesting settings from mysql on every request

Methods
-------

The class defines the following methods:

- [`getCacheWebsiteAttributes()`](#getcachewebsiteattributes) &mdash; Returns the cached tracker data of a website: goals, URLs, and what plugins add through the `Tracker.Cache.getSiteAttributes` event.
- [`deleteCacheWebsiteAttributes()`](#deletecachewebsiteattributes) &mdash; Deletes the cached tracker data of a website.

<a name="getcachewebsiteattributes" id="getcachewebsiteattributes"></a>
<a name="getCacheWebsiteAttributes" id="getCacheWebsiteAttributes"></a>
### `getCacheWebsiteAttributes()`

Returns the cached tracker data of a website: goals, URLs, and what plugins add through the
`Tracker.Cache.getSiteAttributes` event.

#### Signature

-  It accepts the following parameter(s):
    - `$idSite` (`int`) &mdash;
       The ID of the website.

- *Returns:*  `array` &mdash;
    The site attributes, built and cached on a cache miss; an empty array for an invalid site ID.

<a name="deletecachewebsiteattributes" id="deletecachewebsiteattributes"></a>
<a name="deleteCacheWebsiteAttributes" id="deleteCacheWebsiteAttributes"></a>
### `deleteCacheWebsiteAttributes()`

Deletes the cached tracker data of a website. Call it after changing data a plugin exposes through the
`Tracker.Cache.getSiteAttributes` event.

#### Signature

-  It accepts the following parameter(s):
    - `$idSite` (`string`|`int`) &mdash;
       The ID of the website to clear the cache for.
- It does not return anything or a mixed result.

