<small>Piwik\Plugins\CoreVisualizations\Visualizations\</small>

Sparklines
==========

Reads the requested DataTable from the API and prepares data for the Sparklines view.

The sparklines view currently only supports requesting columns from the same API (the API method of the defining
report) via {Sparklines\Config::addSparklineMetric($columns = array('nb_visits', 'nb_uniq_visitors'))}.

Example:
$view->config->addSparklineMetric('nb_visits'); // if an array of metrics given, they will be displayed comma separated
$view->config->addTranslation('nb_visits', 'Visits');
Results in: [sparkline image] X visits
Data is fetched from the configured $view->requestConfig->apiMethodToRequestDataTable.

Properties
----------

This class defines the following properties:

- [`$dataTable`](#$datatable) &mdash; DataTable loaded from the API for this ViewDataTable. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`$config`](#$config)
- [`$requestConfig`](#$requestconfig) &mdash; Contains request properties for this visualization. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)

<a name="$datatable" id="$datatable"></a>
<a name="dataTable" id="dataTable"></a>
### `$dataTable`

DataTable loaded from the API for this ViewDataTable.

#### Signature

- It can be one of the following types:
    - [`DataTable`](../../../../Piwik/DataTable.md)
    - [`Map`](../../../../Piwik/DataTable/Map.md)
    - `null`

<a name="$config" id="$config"></a>
<a name="config" id="config"></a>
### `$config`

#### Signature

- It is a [`Config`](../../../../Piwik/Plugins/CoreVisualizations/Visualizations/Sparklines/Config.md) value.

<a name="$requestconfig" id="$requestconfig"></a>
<a name="requestConfig" id="requestConfig"></a>
### `$requestConfig`

Contains request properties for this visualization.

#### Signature

- It is a [`RequestConfig`](../../../../Piwik/ViewDataTable/RequestConfig.md) value.

Methods
-------

The class defines the following methods:

- [`__construct()`](#__construct) &mdash; Constructor. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`getDefaultConfig()`](#getdefaultconfig) &mdash; Returns the default config instance. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`getDefaultRequestConfig()`](#getdefaultrequestconfig) &mdash; Returns the default request config instance. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`getViewDataTableId()`](#getviewdatatableid) &mdash; Returns the viewDataTable ID for this DataTable visualization. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`isViewDataTableId()`](#isviewdatatableid) &mdash; Returns `true` if this instance's or any of its ancestors' viewDataTable IDs equals the supplied ID, `false` if otherwise. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`getDataTable()`](#getdatatable) &mdash; Returns the DataTable loaded from the API. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`setDataTable()`](#setdatatable) &mdash; To prevent calling an API multiple times, the DataTable can be set directly. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`render()`](#render) &mdash; Requests all needed data and renders the view. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`isRequestingSingleDataTable()`](#isrequestingsingledatatable) &mdash; Returns `true` if this instance will request a single DataTable, `false` if requesting more than one. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`canDisplayViewDataTable()`](#candisplayviewdatatable) &mdash; Returns `true` if this visualization can display some type of data or not. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`throwWhenSettingNonOverridableParameter()`](#throwwhensettingnonoverridableparameter) &mdash; Display a meaningful error message when any invalid parameter is being set. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`getNonOverridableParams()`](#getnonoverridableparams) Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`isComparing()`](#iscomparing) &mdash; Returns true if both this current visualization supports comparison, and if comparison query parameters are present in the URL. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`supportsComparison()`](#supportscomparison) &mdash; Implementations should override this method if they support a special comparison view. Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)
- [`getRequestArray()`](#getrequestarray) Inherited from [`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)

<a name="__construct" id="__construct"></a>
<a name="__construct" id="__construct"></a>
### `__construct()`

Constructor. Initializes display and request properties to their default values.

Posts the [ViewDataTable.configure](/api-reference/events#viewdatatableconfigure) event which plugins can use to configure the
way reports are displayed.

#### Signature

-  It accepts the following parameter(s):
    - `$controllerAction`
      
    - `$apiMethodToRequestDataTable`
      
    - `$overrideParams`
      

<a name="getdefaultconfig" id="getdefaultconfig"></a>
<a name="getDefaultConfig" id="getDefaultConfig"></a>
### `getDefaultConfig()`

Returns the default config instance.

Visualizations that define their own display properties should override this method and
return an instance of their new [Config](/api-reference/Piwik/ViewDataTable/Config) descendant.

See the last example here for more information.

#### Signature

- It returns a [`Config`](../../../../Piwik/ViewDataTable/Config.md) value.

<a name="getdefaultrequestconfig" id="getdefaultrequestconfig"></a>
<a name="getDefaultRequestConfig" id="getDefaultRequestConfig"></a>
### `getDefaultRequestConfig()`

Returns the default request config instance.

Visualizations that define their own request properties should override this method and
return an instance of their new [RequestConfig](/api-reference/Piwik/ViewDataTable/RequestConfig) descendant.

See the last example here for more information.

#### Signature

- It returns a [`RequestConfig`](../../../../Piwik/ViewDataTable/RequestConfig.md) value.

<a name="getviewdatatableid" id="getviewdatatableid"></a>
<a name="getViewDataTableId" id="getViewDataTableId"></a>
### `getViewDataTableId()`

Returns the viewDataTable ID for this DataTable visualization.

Derived classes should not override this method. They should instead declare a const ID field
with the viewDataTable ID.

#### Signature

- It returns a `string` value.
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception)

<a name="isviewdatatableid" id="isviewdatatableid"></a>
<a name="isViewDataTableId" id="isViewDataTableId"></a>
### `isViewDataTableId()`

Returns `true` if this instance's or any of its ancestors' viewDataTable IDs equals the supplied ID,
`false` if otherwise.

Can be used to test whether a ViewDataTable object is an instance of a certain visualization or not,
without having to know where that visualization is.

#### Signature

-  It accepts the following parameter(s):
    - `$viewDataTableId` (`string`) &mdash;
       The viewDataTable ID to check for, eg, `'table'`.
- It returns a `bool` value.

<a name="getdatatable" id="getdatatable"></a>
<a name="getDataTable" id="getDataTable"></a>
### `getDataTable()`

Returns the DataTable loaded from the API.

#### Signature

- It returns a [`DataTable`](../../../../Piwik/DataTable.md) value.
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception) &mdash; if not yet loaded.

<a name="setdatatable" id="setdatatable"></a>
<a name="setDataTable" id="setDataTable"></a>
### `setDataTable()`

To prevent calling an API multiple times, the DataTable can be set directly.

It won't be loaded from the API in this case.

#### Signature

-  It accepts the following parameter(s):
    - `$dataTable` ([`DataTable`](../../../../Piwik/DataTable.md)|[`Map`](../../../../Piwik/DataTable/Map.md)) &mdash;
       The DataTable to use.
- It returns a `void` value.

<a name="render" id="render"></a>
<a name="render" id="render"></a>
### `render()`

Requests all needed data and renders the view.

#### Signature


- *Returns:*  `Piwik\View\?string` &mdash;
    Serialized data, eg, (image, array, html...).

<a name="isrequestingsingledatatable" id="isrequestingsingledatatable"></a>
<a name="isRequestingSingleDataTable" id="isRequestingSingleDataTable"></a>
### `isRequestingSingleDataTable()`

Returns `true` if this instance will request a single DataTable, `false` if requesting
more than one.

#### Signature

- It returns a `bool` value.

<a name="candisplayviewdatatable" id="candisplayviewdatatable"></a>
<a name="canDisplayViewDataTable" id="canDisplayViewDataTable"></a>
### `canDisplayViewDataTable()`

Returns `true` if this visualization can display some type of data or not.

New visualization classes should override this method if they can only visualize certain
types of data. The evolution graph visualization, for example, can only visualize
sets of DataTables. If the API method used results in a single DataTable, the evolution
graph footer icon should not be displayed.

#### Signature

-  It accepts the following parameter(s):
    - `$view` ([`ViewDataTable`](../../../../Piwik/Plugin/ViewDataTable.md)) &mdash;
       Contains the API request being checked.
- It returns a `bool` value.

<a name="throwwhensettingnonoverridableparameter" id="throwwhensettingnonoverridableparameter"></a>
<a name="throwWhenSettingNonOverridableParameter" id="throwWhenSettingNonOverridableParameter"></a>
### `throwWhenSettingNonOverridableParameter()`

Display a meaningful error message when any invalid parameter is being set.

#### Signature

-  It accepts the following parameter(s):
    - `$overrideParams`
      
- It does not return anything or a mixed result.

<a name="getnonoverridableparams" id="getnonoverridableparams"></a>
<a name="getNonOverridableParams" id="getNonOverridableParams"></a>
### `getNonOverridableParams()`

#### Signature

-  It accepts the following parameter(s):
    - `$overrideParams`
      
- It returns a `array` value.

<a name="iscomparing" id="iscomparing"></a>
<a name="isComparing" id="isComparing"></a>
### `isComparing()`

Returns true if both this current visualization supports comparison, and if comparison query parameters
are present in the URL.

#### Signature

- It returns a `bool` value.

<a name="supportscomparison" id="supportscomparison"></a>
<a name="supportsComparison" id="supportsComparison"></a>
### `supportsComparison()`

Implementations should override this method if they support a special comparison view. By
default, it is assumed visualizations do not support comparison.

#### Signature

- It returns a `bool` value.

<a name="getrequestarray" id="getrequestarray"></a>
<a name="getRequestArray" id="getRequestArray"></a>
### `getRequestArray()`

#### Signature

- It does not return anything or a mixed result.

