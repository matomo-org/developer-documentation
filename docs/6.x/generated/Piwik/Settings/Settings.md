<small>Piwik\Settings\</small>

Settings
========

Base class of all settings providers.

Properties
----------

This abstract class defines the following properties:

- [`$title`](#$title) &mdash; By default the plugin name is shown in the UI when managing plugin settings.

<a name="$title" id="$title"></a>
<a name="title" id="title"></a>
### `$title`

By default the plugin name is shown in the UI when managing plugin settings. However, you can overwrite
 the displayed title by specifying a title.

#### Signature

- It is a `string` value.

Methods
-------

The abstract class defines the following methods:

- [`__construct()`](#__construct)
- [`getTitle()`](#gettitle)
- [`getPluginName()`](#getpluginname) &mdash; Returns the name of the plugin the settings belong to.
- [`getSetting()`](#getsetting) &mdash; Returns the setting with the given name, or null if no such setting was added.
- [`init()`](#init) &mdash; Implemented by descendants to define the settings, usually by calling `makeSetting()`.
- [`getSettingsWritableByCurrentUser()`](#getsettingswritablebycurrentuser) &mdash; Returns the settings that can be displayed for the current user.
- [`addSetting()`](#addsetting) &mdash; Adds a new setting to the settings container.
- [`save()`](#save) &mdash; Saves (persists) the current setting values in the database.

<a name="__construct" id="__construct"></a>
<a name="__construct" id="__construct"></a>
### `__construct()`

#### Signature


<a name="gettitle" id="gettitle"></a>
<a name="getTitle" id="getTitle"></a>
### `getTitle()`

#### Signature

- It does not return anything or a mixed result.

<a name="getpluginname" id="getpluginname"></a>
<a name="getPluginName" id="getPluginName"></a>
### `getPluginName()`

Returns the name of the plugin the settings belong to.

#### Signature


- *Returns:*  `string` &mdash;
    The plugin name.

<a name="getsetting" id="getsetting"></a>
<a name="getSetting" id="getSetting"></a>
### `getSetting()`

Returns the setting with the given name, or null if no such setting was added.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The setting name.

- *Returns:*  `Piwik\Settings\?Setting` &mdash;
    The setting, or null if there is none.

<a name="init" id="init"></a>
<a name="init" id="init"></a>
### `init()`

Implemented by descendants to define the settings, usually by calling `makeSetting()`.

Called from the constructor of the system, user and measurable settings classes.

#### Signature

- It does not return anything or a mixed result.

<a name="getsettingswritablebycurrentuser" id="getsettingswritablebycurrentuser"></a>
<a name="getSettingsWritableByCurrentUser" id="getSettingsWritableByCurrentUser"></a>
### `getSettingsWritableByCurrentUser()`

Returns the settings that can be displayed for the current user.

#### Signature

- It returns a [`Setting[]`](../../Piwik/Settings/Setting.md) value.

<a name="addsetting" id="addsetting"></a>
<a name="addSetting" id="addSetting"></a>
### `addSetting()`

Adds a new setting to the settings container.

#### Signature

-  It accepts the following parameter(s):
    - `$setting` ([`Setting`](../../Piwik/Settings/Setting.md)) &mdash;
      
- It does not return anything or a mixed result.
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception) &mdash; If there is a setting with the same name that already exists.
                         If the name contains non-alphanumeric characters.

<a name="save" id="save"></a>
<a name="save" id="save"></a>
### `save()`

Saves (persists) the current setting values in the database.

#### Signature

- It does not return anything or a mixed result.

