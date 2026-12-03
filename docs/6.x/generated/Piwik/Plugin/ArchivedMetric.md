<small>Piwik\Plugin\</small>

ArchivedMetric
==============

Represents a metric that is calculated from a dimension column when archiving, eg, a count or sum of a log table column.

Methods
-------

The class defines the following methods:

- [`getName()`](#getname) &mdash; Returns the name of the metric.
- [`getTranslatedName()`](#gettranslatedname) &mdash; Returns the translated name of the metric.
- [`getCategoryId()`](#getcategoryid) &mdash; Returns the ID of the category the metric belongs to.
- [`getDocumentation()`](#getdocumentation) &mdash; Returns the documentation text of the metric.
- [`getSemanticType()`](#getsemantictype) &mdash; Returns this metric's semantic type.
- [`format()`](#format) &mdash; Returns a formatted metric value.
- [`beforeFormat()`](#beforeformat) &mdash; Executed before formatting all metrics for a report.
- [`getMetric()`](#getmetric) &mdash; Helper method that will access a metric in a [Row](/api-reference/Piwik/DataTable/Row) or array either by its name or by its special numerical index value. Inherited from [`Metric`](../../Piwik/Plugin/Metric.md)
- [`getMetricValues()`](#getmetricvalues) &mdash; Helper method that will determine the actual column name for a metric in a [DataTable](/api-reference/Piwik/DataTable) and return every column value for this name. Inherited from [`Metric`](../../Piwik/Plugin/Metric.md)
- [`getActualMetricColumn()`](#getactualmetriccolumn) &mdash; Helper method that determines the actual column for a metric in a [DataTable](/api-reference/Piwik/DataTable). Inherited from [`Metric`](../../Piwik/Plugin/Metric.md)
- [`setCategory()`](#setcategory) &mdash; Sets the ID of the category the metric belongs to.
- [`setDocumentation()`](#setdocumentation) &mdash; Sets the documentation text shown for the metric.
- [`setTranslatedName()`](#settranslatedname) &mdash; Sets the translated name of the metric, or a translation key.
- [`setType()`](#settype) &mdash; Sets the data type of the metric.
- [`setName()`](#setname) &mdash; Sets the name of the metric.
- [`getType()`](#gettype) &mdash; Returns the data type of the metric.

<a name="getname" id="getname"></a>
<a name="getName" id="getName"></a>
### `getName()`

Returns the name of the metric.

#### Signature

- It returns a `string` value.

<a name="gettranslatedname" id="gettranslatedname"></a>
<a name="getTranslatedName" id="getTranslatedName"></a>
### `getTranslatedName()`

Returns the translated name of the metric.

#### Signature

- It returns a `string` value.

<a name="getcategoryid" id="getcategoryid"></a>
<a name="getCategoryId" id="getCategoryId"></a>
### `getCategoryId()`

Returns the ID of the category the metric belongs to.

#### Signature

- It returns a `string` value.

<a name="getdocumentation" id="getdocumentation"></a>
<a name="getDocumentation" id="getDocumentation"></a>
### `getDocumentation()`

Returns the documentation text of the metric.

#### Signature

- It returns a `string` value.

<a name="getsemantictype" id="getsemantictype"></a>
<a name="getSemanticType" id="getSemanticType"></a>
### `getSemanticType()`

Returns this metric's semantic type. This can be used to provide the semantic
type for processed metrics.

A metric's semantic type is metadata used primarily in integrations with Matomo
and third party services/applications. It provides information that can be used
to determine how to display or use the information.

It is recommended for your plugin to provide this information so users of third
party services that connect with Matomo can make full use of the data your plugin
tracks.

See [Dimension](/api-reference/Piwik/Columns/Dimension) for the list of available semantic types.

#### Signature


- *Returns:*  `string`|`null` &mdash;
    

<a name="format" id="format"></a>
<a name="format" id="format"></a>
### `format()`

Returns a formatted metric value. This value is what appears in API output. From within Piwik,
(core & plugins) the computed value is used. Only when outputting to the API does a metric
get formatted.

By default, just returns the value.

#### Signature

-  It accepts the following parameter(s):
    - `$value` (`mixed`) &mdash;
       The metric value.
    - `$formatter` ([`Formatter`](../../Piwik/Metrics/Formatter.md)) &mdash;
       The formatter to use when formatting a value.

- *Returns:*  `mixed` &mdash;
    $value

<a name="beforeformat" id="beforeformat"></a>
<a name="beforeFormat" id="beforeFormat"></a>
### `beforeFormat()`

Executed before formatting all metrics for a report. Implementers can return `false`
to skip formatting this metric and can use this method to access information needed for
formatting (for example, the site ID).

#### Signature

-  It accepts the following parameter(s):
    - `$report`
      
    - `$table` ([`DataTable`](../../Piwik/DataTable.md)) &mdash;
      

- *Returns:*  `bool` &mdash;
    Return `true` to format the metric for the table, `false` to skip formatting.

<a name="getmetric" id="getmetric"></a>
<a name="getMetric" id="getMetric"></a>
### `getMetric()`

Helper method that will access a metric in a [Row](/api-reference/Piwik/DataTable/Row) or array either by
its name or by its special numerical index value.

#### Signature

-  It accepts the following parameter(s):
    - `$row` ([`Row`](../../Piwik/DataTable/Row.md)|`array`) &mdash;
      
    - `$columnName` (`string`) &mdash;
      
    - `$mappingNameToId` (`int[]`|`null`) &mdash;
       A custom mapping of metric names to special index values. By default Metrics::getMappingFromNameToId() is used.

- *Returns:*  `mixed` &mdash;
    The metric value or false if none exists.

<a name="getmetricvalues" id="getmetricvalues"></a>
<a name="getMetricValues" id="getMetricValues"></a>
### `getMetricValues()`

Helper method that will determine the actual column name for a metric in a
[DataTable](/api-reference/Piwik/DataTable) and return every column value for this name.

#### Signature

-  It accepts the following parameter(s):
    - `$table` ([`DataTable`](../../Piwik/DataTable.md)) &mdash;
      
    - `$columnName`
      
    - `$mappingNameToId`
      
- It returns a `array` value.

<a name="getactualmetriccolumn" id="getactualmetriccolumn"></a>
<a name="getActualMetricColumn" id="getActualMetricColumn"></a>
### `getActualMetricColumn()`

Helper method that determines the actual column for a metric in a [DataTable](/api-reference/Piwik/DataTable).

#### Signature

-  It accepts the following parameter(s):
    - `$table` ([`DataTable`](../../Piwik/DataTable.md)) &mdash;
      
    - `$columnName`
      
    - `$mappingNameToId`
      
- It returns a `string` value.

<a name="setcategory" id="setcategory"></a>
<a name="setCategory" id="setCategory"></a>
### `setCategory()`

Sets the ID of the category the metric belongs to.

#### Signature

-  It accepts the following parameter(s):
    - `$category` (`string`) &mdash;
       The category ID.
- It returns a `$this` value.

<a name="setdocumentation" id="setdocumentation"></a>
<a name="setDocumentation" id="setDocumentation"></a>
### `setDocumentation()`

Sets the documentation text shown for the metric.

#### Signature

-  It accepts the following parameter(s):
    - `$documentation` (`string`) &mdash;
       The translated documentation.
- It returns a `$this` value.

<a name="settranslatedname" id="settranslatedname"></a>
<a name="setTranslatedName" id="setTranslatedName"></a>
### `setTranslatedName()`

Sets the translated name of the metric, or a translation key.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The name or translation key.
- It returns a `$this` value.

<a name="settype" id="settype"></a>
<a name="setType" id="setType"></a>
### `setType()`

Sets the data type of the metric.

#### Signature

-  It accepts the following parameter(s):
    - `$type` (`string`) &mdash;
       One of the `Dimension::TYPE_*` constants.
- It returns a `$this` value.

<a name="setname" id="setname"></a>
<a name="setName" id="setName"></a>
### `setName()`

Sets the name of the metric.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The metric name.
- It returns a `$this` value.

<a name="gettype" id="gettype"></a>
<a name="getType" id="getType"></a>
### `getType()`

Returns the data type of the metric.

#### Signature


- *Returns:*  `string` &mdash;
    One of the `Dimension::TYPE_*` constants, or an empty string if none was set.

