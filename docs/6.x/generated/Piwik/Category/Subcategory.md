<small>Piwik\Category\</small>

Subcategory
===========

Base type for subcategories.

All widgets within a subcategory will be rendered in the Piwik reporting UI under the same page. By default
you do not have to specify any subcategory as they are created automatically. Only create a subcategory if you
want to change the name for a specific subcategoryId or if you want to specify a different order so the subcategory
appears eg at a different order in the reporting menu. It also affects the order of reports in
`API.getReportMetadata` and wherever we display any reports.

To define a subcategory just place a subclass within the `Categories` folder of your plugin.

Subcategories can also be added through the [Category.addSubcategories](/api-reference/events#categoryaddsubcategories) event.

Properties
----------

This class defines the following properties:

- [`$id`](#$id) &mdash; The id of the subcategory, see eg [WidgetConfig::setSubcategoryId()](/api-reference/Piwik/Widget/WidgetConfig#setsubcategoryid) or [Report::getSubcategoryId()](/api-reference/Piwik/Plugin/Report#getsubcategoryid).
- [`$categoryId`](#$categoryid) &mdash; The id of the category the subcategory belongs to, must be specified.
- [`$name`](#$name) &mdash; The name that shall be used in the menu etc, defaults to the specified [$id](/api-reference/Piwik/Category/Subcategory#$id).
- [`$order`](#$order) &mdash; The order of the subcategory.

<a name="$id" id="$id"></a>
<a name="id" id="id"></a>
### `$id`

The id of the subcategory, see eg [WidgetConfig::setSubcategoryId()](/api-reference/Piwik/Widget/WidgetConfig#setsubcategoryid) or
[Report::getSubcategoryId()](/api-reference/Piwik/Plugin/Report#getsubcategoryid). The id will be used in the Piwik reporting URL and as the name
in the Piwik reporting submenu. If you want to define a different URL and name, specify a [$name](/api-reference/Piwik/Category/Subcategory#$name).

For example you might want to have the actual GoalId (eg '4') in the URL but the actual goal name in the
submenu (eg 'Downloads'). In this case one should specify `$id=4;$name='Downloads'`.

Eg 'General_Overview' or 'VisitTime_ByServerTimeWidgetName'.

#### Signature

- It is a `string` value.

<a name="$categoryid" id="$categoryid"></a>
<a name="categoryId" id="categoryId"></a>
### `$categoryId`

The id of the category the subcategory belongs to, must be specified.

See [WidgetConfig::setCategoryId()](/api-reference/Piwik/Widget/WidgetConfig#setcategoryid) or [Report::getCategoryId()](/api-reference/Piwik/Plugin/Report#getcategoryid).

A translation key eg 'General_Visits' or 'Goals_Goals'.

#### Signature

- It is a `string` value.

<a name="$name" id="$name"></a>
<a name="name" id="name"></a>
### `$name`

The name that shall be used in the menu etc, defaults to the specified [$id](/api-reference/Piwik/Category/Subcategory#$id). See [$id](/api-reference/Piwik/Category/Subcategory#$id).

#### Signature

- It is a `string` value.

<a name="$order" id="$order"></a>
<a name="order" id="order"></a>
### `$order`

The order of the subcategory. The lower the value the earlier a widget or a report will be displayed.

#### Signature

- It is a `int` value.

Methods
-------

The class defines the following methods:

- [`setId()`](#setid) &mdash; Sets (overwrites) the id of the subcategory see [$id](/api-reference/Piwik/Category/Subcategory#$id).
- [`getId()`](#getid) &mdash; Get the id of the subcategory.
- [`getCategoryId()`](#getcategoryid) &mdash; Get the specified categoryId see [$categoryId](/api-reference/Piwik/Category/Subcategory#$categoryid).
- [`setCategoryId()`](#setcategoryid) &mdash; Sets (overwrites) the categoryId see [$categoryId](/api-reference/Piwik/Category/Subcategory#$categoryid).
- [`setName()`](#setname) &mdash; Sets (overwrites) the name see [$name](/api-reference/Piwik/Category/Subcategory#$name) and [$id](/api-reference/Piwik/Category/Subcategory#$id).
- [`getName()`](#getname) &mdash; Get the name of the subcategory.
- [`setOrder()`](#setorder) &mdash; Sets (overwrites) the order see [$order](/api-reference/Piwik/Category/Subcategory#$order).
- [`getOrder()`](#getorder) &mdash; Get the order of the subcategory.
- [`getHelp()`](#gethelp) &mdash; Get the help text (if any) for this category.

<a name="setid" id="setid"></a>
<a name="setId" id="setId"></a>
### `setId()`

Sets (overwrites) the id of the subcategory see [$id](/api-reference/Piwik/Category/Subcategory#$id).

#### Signature

-  It accepts the following parameter(s):
    - `$id` (`string`) &mdash;
       A translation key eg 'General_Overview'.
- It returns a [`Subcategory`](../../Piwik/Category/Subcategory.md) value.

<a name="getid" id="getid"></a>
<a name="getId" id="getId"></a>
### `getId()`

Get the id of the subcategory.

#### Signature

- It returns a `string` value.

<a name="getcategoryid" id="getcategoryid"></a>
<a name="getCategoryId" id="getCategoryId"></a>
### `getCategoryId()`

Get the specified categoryId see [$categoryId](/api-reference/Piwik/Category/Subcategory#$categoryid).

#### Signature

- It returns a `string` value.

<a name="setcategoryid" id="setcategoryid"></a>
<a name="setCategoryId" id="setCategoryId"></a>
### `setCategoryId()`

Sets (overwrites) the categoryId see [$categoryId](/api-reference/Piwik/Category/Subcategory#$categoryid).

#### Signature

-  It accepts the following parameter(s):
    - `$categoryId` (`string`) &mdash;
      
- It returns a [`Subcategory`](../../Piwik/Category/Subcategory.md) value.

<a name="setname" id="setname"></a>
<a name="setName" id="setName"></a>
### `setName()`

Sets (overwrites) the name see [$name](/api-reference/Piwik/Category/Subcategory#$name) and [$id](/api-reference/Piwik/Category/Subcategory#$id).

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       A translation key eg 'General_Overview'.
- It returns a [`Subcategory`](../../Piwik/Category/Subcategory.md) value.

<a name="getname" id="getname"></a>
<a name="getName" id="getName"></a>
### `getName()`

Get the name of the subcategory.

#### Signature

- It returns a `string` value.

<a name="setorder" id="setorder"></a>
<a name="setOrder" id="setOrder"></a>
### `setOrder()`

Sets (overwrites) the order see [$order](/api-reference/Piwik/Category/Subcategory#$order).

#### Signature

-  It accepts the following parameter(s):
    - `$order` (`int`) &mdash;
      
- It returns a [`Subcategory`](../../Piwik/Category/Subcategory.md) value.

<a name="getorder" id="getorder"></a>
<a name="getOrder" id="getOrder"></a>
### `getOrder()`

Get the order of the subcategory.

#### Signature

- It returns a `int` value.

<a name="gethelp" id="gethelp"></a>
<a name="getHelp" id="getHelp"></a>
### `getHelp()`

Get the help text (if any) for this category.

#### Signature


- *Returns:*  `null`|`string` &mdash;
    

