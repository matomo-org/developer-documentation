<small>Piwik\Access\</small>

Capability
==========

Base class for capabilities that plugins add using the `Access.Capability.addCapabilities` event.

Methods
-------

The abstract class defines the following methods:

- [`getId()`](#getid) &mdash; Returns the unique ID of the capability, e.g.
- [`getName()`](#getname) &mdash; Returns the display name of the capability.
- [`getCategory()`](#getcategory) &mdash; Returns the category the capability is grouped under.
- [`getDescription()`](#getdescription) &mdash; Returns the description of the capability.
- [`getIncludedInRoles()`](#getincludedinroles) &mdash; Returns the roles that include this capability by default, e.g.
- [`getHelpUrl()`](#gethelpurl) &mdash; Returns the URL of the help page for the capability.
- [`hasRoleCapability()`](#hasrolecapability) &mdash; Returns whether the given role includes this capability by default.

<a name="getid" id="getid"></a>
<a name="getId" id="getId"></a>
### `getId()`

Returns the unique ID of the capability, e.g. `'tagmanager_publish_live_container'`. It may only contain
`a-zA-Z0-9_-` and must not be longer than 50 characters.

#### Signature


- *Returns:*  `string` &mdash;
    The capability ID.

<a name="getname" id="getname"></a>
<a name="getName" id="getName"></a>
### `getName()`

Returns the display name of the capability.

#### Signature


- *Returns:*  `string` &mdash;
    The translated name.

<a name="getcategory" id="getcategory"></a>
<a name="getCategory" id="getCategory"></a>
### `getCategory()`

Returns the category the capability is grouped under.

#### Signature


- *Returns:*  `string` &mdash;
    The translated category name.

<a name="getdescription" id="getdescription"></a>
<a name="getDescription" id="getDescription"></a>
### `getDescription()`

Returns the description of the capability.

#### Signature


- *Returns:*  `string` &mdash;
    The translated description.

<a name="getincludedinroles" id="getincludedinroles"></a>
<a name="getIncludedInRoles" id="getIncludedInRoles"></a>
### `getIncludedInRoles()`

Returns the roles that include this capability by default, e.g. `Piwik\Access\Role\Admin::ID`.

#### Signature


- *Returns:*  `array` &mdash;
    The role IDs.

<a name="gethelpurl" id="gethelpurl"></a>
<a name="getHelpUrl" id="getHelpUrl"></a>
### `getHelpUrl()`

Returns the URL of the help page for the capability.

#### Signature


- *Returns:*  `string` &mdash;
    The URL, or an empty string if there is none.

<a name="hasrolecapability" id="hasrolecapability"></a>
<a name="hasRoleCapability" id="hasRoleCapability"></a>
### `hasRoleCapability()`

Returns whether the given role includes this capability by default.

#### Signature

-  It accepts the following parameter(s):
    - `$idRole` (`string`) &mdash;
       The role ID.

- *Returns:*  `bool` &mdash;
    True if the role is listed in [getIncludedInRoles()](/api-reference/Piwik/Access/Capability#getincludedinroles).

