<small>Piwik\Plugins\UserCountry\</small>

LocationProvider
================

The base class of all LocationProviders.

LocationProviders attempt to determine a visitor's location using
visit information. All LocationProviders require a visitor's IP address, some
require more, such as the browser language.

Plugins add a provider by placing a subclass in their `LocationProvider` directory.

Methods
-------

The abstract class defines the following methods:

- [`getLocation()`](#getlocation) &mdash; Returns location information based on visitor information.
- [`isAvailable()`](#isavailable) &mdash; Returns whether this provider is available for use.
- [`isWorking()`](#isworking) &mdash; Returns whether this provider is working.
- [`getInfo()`](#getinfo) &mdash; Returns information about this location provider.
- [`getSupportedLocationInfo()`](#getsupportedlocationinfo) &mdash; Returns an array mapping location result keys w/ bool values indicating whether that information is supported by this provider.
- [`completeLocationResult()`](#completelocationresult) &mdash; Tries to fill in any missing information in a location result.
- [`getIpFromInfo()`](#getipfrominfo) &mdash; Returns an IP address from an array that was passed into getLocation.

<a name="getlocation" id="getlocation"></a>
<a name="getLocation" id="getLocation"></a>
### `getLocation()`

Returns location information based on visitor information.

The result of this function will be an array. The array can store some or all of
the following information:

- Continent Code: The code of the visitor's continent.
      (array key is self::CONTINENT_CODE_KEY)
- Continent Name: The name of the visitor's continent.
      (array key is self::CONTINENT_NAME_KEY)
- Country Code: The code of the visitor's country.
      (array key is self::COUNTRY_CODE_KEY)
- Country Name: The name of the visitor's country.
      (array key is self::COUNTRY_NAME_KEY)
- Region Code: The code of the visitor's region.
      (array key is self::REGION_CODE_KEY)
- Region Name: The name of the visitor's region.
      (array key is self::REGION_NAME_KEY)
- City Name: The name of the visitor's city.
      (array key is self::CITY_NAME_KEY)
- Area Code: The visitor's area code.
      (array key is self::AREA_CODE_KEY)
- Latitude: The visitor's latitude.
      (array key is self::LATITUDE_KEY)
- Longitude: The visitor's longitude.
      (array key is self::LONGITUDE_KEY)
- Postal Code: The visitor's postal code.
      (array key is self::POSTAL_CODE_KEY)
- ISP: The visitor's ISP.
      (array key is self::ISP_KEY)
- Org: The company/organization of the visitor's IP.
      (array key is self::ORG_KEY)

The bundled providers, except the disabled one, try to return at least the visitor's country.

#### Signature

-  It accepts the following parameter(s):
    - `$info` (`array`) &mdash;
       What this must contain depends on the specific provider implementation. All providers require an 'ip' key mapped to the visitor's IP address.

- *Returns:*  `array`|`false` &mdash;
    The location result keyed by the `*_KEY` constants, or false if the location could not be
                    determined.

<a name="isavailable" id="isavailable"></a>
<a name="isAvailable" id="isAvailable"></a>
### `isAvailable()`

Returns whether this provider is available for use.

#### Signature


- *Returns:*  `bool` &mdash;
    True if the provider is available. The bundled GeoIP2 server module provider returns an HTML note
             instead of false, which only some core checks treat as unavailable, so providers must return a
             bool.

<a name="isworking" id="isworking"></a>
<a name="isWorking" id="isWorking"></a>
### `isWorking()`

Returns whether this provider is working.

#### Signature


- *Returns:*  `bool`|`string` &mdash;
    True if working, otherwise false or an HTML error message, which core shows as the
                    provider's status. Some core checks treat a message as working.

<a name="getinfo" id="getinfo"></a>
<a name="getInfo" id="getInfo"></a>
### `getInfo()`

Returns information about this location provider. Contains an id, title, description & order:

array(
    'id' => 'geoip2php',
    'title' => '...',
    'description' => '...',
    'order' => 3
);

#### Signature


- *Returns:*  `array` &mdash;
    The provider information: 'id', 'title' and 'description' (text or translation keys, translated
              only in the provider list; the description may contain HTML), 'order' (position in the provider
              list), optionally 'install_docs' and 'extra_message' (HTML).

<a name="getsupportedlocationinfo" id="getsupportedlocationinfo"></a>
<a name="getSupportedLocationInfo" id="getSupportedLocationInfo"></a>
### `getSupportedLocationInfo()`

Returns an array mapping location result keys w/ bool values indicating whether
that information is supported by this provider. If it is not supported, that means
this provider either cannot get this information, or is not configured to get it.

#### Signature


- *Returns:*  `array` &mdash;
    eg. array(self::CONTINENT_CODE_KEY => true,
                        self::CONTINENT_NAME_KEY => true,
                        self::ORG_KEY => false)
              The result is not guaranteed to have keys for every type of location
              info.

<a name="completelocationresult" id="completelocationresult"></a>
<a name="completeLocationResult" id="completeLocationResult"></a>
### `completeLocationResult()`

Tries to fill in any missing information in a location result.

This method will try to set the continent code, continent name and country name
using other information, and rounds the latitude and longitude or removes them if not numeric.

Note: This function must always be called by location providers in getLocation.

#### Signature

-  It accepts the following parameter(s):
    - `$location` (`array`) &mdash;
       The location information to modify.
- It does not return anything or a mixed result.

<a name="getipfrominfo" id="getipfrominfo"></a>
<a name="getIpFromInfo" id="getIpFromInfo"></a>
### `getIpFromInfo()`

Returns an IP address from an array that was passed into getLocation. This
will return an IPv4 address or IPv6 address.

#### Signature

-  It accepts the following parameter(s):
    - `$info` (`array`) &mdash;
       Must have 'ip' key.

- *Returns:*  `string` &mdash;
    The IPv4 or IPv6 address as a string.

