<small>Piwik\Category\</small>

Category
========

Base type for category.

Categories are displayed in the menu sorted by [$order](/api-reference/Piwik/Category/Category#$order).
To define a category, place a subclass within the `Categories` folder of your plugin.

Properties
----------

This class defines the following properties:

- [`$id`](#$id) &mdash; The id of the category as specified eg in [WidgetConfig::setCategoryId()](/api-reference/Piwik/Widget/WidgetConfig#setcategoryid) or [Report::getCategoryId()](/api-reference/Piwik/Plugin/Report#getcategoryid).
- [`$groups`](#$groups) &mdash; The reporting menu groups (top-level menu sections) this category is shown in.
- [`$order`](#$order) &mdash; The order of the category.
- [`$icon`](#$icon) &mdash; The icon for this category, eg 'icon-user'
- [`$widget`](#$widget) &mdash; Optional widget spec to replace the category in the reporting menu, e.g.

<a name="$id" id="$id"></a>
<a name="id" id="id"></a>
### `$id`

The id of the category as specified eg in [WidgetConfig::setCategoryId()](/api-reference/Piwik/Widget/WidgetConfig#setcategoryid) or
[Report::getCategoryId()](/api-reference/Piwik/Plugin/Report#getcategoryid). The id is used as the name in the menu and will be visible in the
URL. Should be a translation key, eg 'General_Visits'.

#### Signature

- It is a `string` value.

<a name="$groups" id="$groups"></a>
<a name="groups" id="groups"></a>
### `$groups`

The reporting menu groups (top-level menu sections) this category is shown in. An empty list means
the category is shown in the default Analytics reporting menu only. A category may belong to more
than one group, e.g. to be shown both in Analytics and in a dedicated section such as "AI Insights"
during a transition. Group ids should be translation keys so they can be used as the section label.

#### Signature

- It is a `string[]` value.

<a name="$order" id="$order"></a>
<a name="order" id="order"></a>
### `$order`

The order of the category. The lower the value the further up the category appears in the reporting menu.

#### Signature

- It is a `int` value.

<a name="$icon" id="$icon"></a>
<a name="icon" id="icon"></a>
### `$icon`

The icon for this category, eg 'icon-user'

#### Signature

- It is a `string` value.

<a name="$widget" id="$widget"></a>
<a name="widget" id="widget"></a>
### `$widget`

Optional widget spec to replace the category in the reporting menu, e.g. Marketplace.RichMenuButton

#### Signature

- It is a `string` value.

Methods
-------

The class defines the following methods:

- [`setOrder()`](#setorder) &mdash; Sets (overwrites) the order of the category, see [$order](/api-reference/Piwik/Category/Category#$order).
- [`getOrder()`](#getorder) &mdash; Returns the order of the category.
- [`setId()`](#setid) &mdash; Sets (overwrites) the id of the category, see [$id](/api-reference/Piwik/Category/Category#$id).
- [`getId()`](#getid) &mdash; Returns the id of the category, a translation key such as `'General_Visits'`.
- [`setGroups()`](#setgroups) &mdash; Sets the reporting menu groups this category should be shown in.
- [`getGroups()`](#getgroups) &mdash; Returns the reporting menu groups this category is shown in.
- [`getDisplayName()`](#getdisplayname) &mdash; Returns the translated name of the category.
- [`setIcon()`](#seticon) &mdash; Sets (overwrites) the icon of the category, see [$icon](/api-reference/Piwik/Category/Category#$icon).
- [`getIcon()`](#geticon) &mdash; Returns the icon of the category.
- [`setWidget()`](#setwidget) &mdash; Sets (overwrites) the widget of the category, see [$widget](/api-reference/Piwik/Category/Category#$widget).
- [`getWidget()`](#getwidget) &mdash; Returns the widget of the category.
- [`getHelp()`](#gethelp) &mdash; Get the help text (if any) for this category.

<a name="setorder" id="setorder"></a>
<a name="setOrder" id="setOrder"></a>
### `setOrder()`

Sets (overwrites) the order of the category, see [$order](/api-reference/Piwik/Category/Category#$order).

#### Signature

-  It accepts the following parameter(s):
    - `$order` (`int`) &mdash;
       The order; the lower the value, the further up the category appears.

- *Returns:*  [`Category`](../../Piwik/Category/Category.md) &mdash;
    This category, for method chaining.

<a name="getorder" id="getorder"></a>
<a name="getOrder" id="getOrder"></a>
### `getOrder()`

Returns the order of the category.

#### Signature


- *Returns:*  `int` &mdash;
    The order of the category.

<a name="setid" id="setid"></a>
<a name="setId" id="setId"></a>
### `setId()`

Sets (overwrites) the id of the category, see [$id](/api-reference/Piwik/Category/Category#$id).

#### Signature

-  It accepts the following parameter(s):
    - `$id` (`string`) &mdash;
       A translation key, eg 'General_Visits'.

- *Returns:*  [`Category`](../../Piwik/Category/Category.md) &mdash;
    This category, for method chaining.

<a name="getid" id="getid"></a>
<a name="getId" id="getId"></a>
### `getId()`

Returns the id of the category, a translation key such as `'General_Visits'`.

#### Signature


- *Returns:*  `string` &mdash;
    The category id.

<a name="setgroups" id="setgroups"></a>
<a name="setGroups" id="setGroups"></a>
### `setGroups()`

Sets the reporting menu groups this category should be shown in.

#### Signature

-  It accepts the following parameter(s):
    - `$groups` (`array`) &mdash;
       The group ids; duplicates are removed.

- *Returns:*  [`Category`](../../Piwik/Category/Category.md) &mdash;
    This category, for method chaining.

<a name="getgroups" id="getgroups"></a>
<a name="getGroups" id="getGroups"></a>
### `getGroups()`

Returns the reporting menu groups this category is shown in. Falls back to the default Analytics
group when no explicit group was set, so every category always belongs to at least one group.

#### Signature


- *Returns:*  `array` &mdash;
    The group ids.

<a name="getdisplayname" id="getdisplayname"></a>
<a name="getDisplayName" id="getDisplayName"></a>
### `getDisplayName()`

Returns the translated name of the category.

#### Signature


- *Returns:*  `string` &mdash;
    The translated category name.

<a name="seticon" id="seticon"></a>
<a name="setIcon" id="setIcon"></a>
### `setIcon()`

Sets (overwrites) the icon of the category, see [$icon](/api-reference/Piwik/Category/Category#$icon).

#### Signature

-  It accepts the following parameter(s):
    - `$icon` (`string`) &mdash;
       The CSS class of the icon, eg 'icon-user'.

- *Returns:*  [`Category`](../../Piwik/Category/Category.md) &mdash;
    This category, for method chaining.

<a name="geticon" id="geticon"></a>
<a name="getIcon" id="getIcon"></a>
### `getIcon()`

Returns the icon of the category.

#### Signature


- *Returns:*  `string` &mdash;
    The icon class.

<a name="setwidget" id="setwidget"></a>
<a name="setWidget" id="setWidget"></a>
### `setWidget()`

Sets (overwrites) the widget of the category, see [$widget](/api-reference/Piwik/Category/Category#$widget).

#### Signature

-  It accepts the following parameter(s):
    - `$widget` (`string`) &mdash;
       The widget spec, eg 'Marketplace.RichMenuButton'.

- *Returns:*  [`Category`](../../Piwik/Category/Category.md) &mdash;
    This category, for method chaining.

<a name="getwidget" id="getwidget"></a>
<a name="getWidget" id="getWidget"></a>
### `getWidget()`

Returns the widget of the category.

#### Signature


- *Returns:*  `string` &mdash;
    The widget spec, or an empty string if none is set.

<a name="gethelp" id="gethelp"></a>
<a name="getHelp" id="getHelp"></a>
### `getHelp()`

Get the help text (if any) for this category.

#### Signature


- *Returns:*  `null`|`string` &mdash;
    The help text, or null if there is none.

