<small>Piwik\Archive\</small>

ArchiveQuery
============

Query interface for reading archived data, as returned by [Archive::build()](/api-reference/Piwik/Archive#build).

Results are indexed by site ID when the query is for several sites or for `'all'` sites, and by period when it is
for several periods or for a multiple-period date such as `last7` with a period other than `range`.

Methods
-------

The interface defines the following methods:

- [`getNumeric()`](#getnumeric) &mdash; Returns archived numeric records.
- [`getDataTableFromNumeric()`](#getdatatablefromnumeric) &mdash; Returns archived numeric records as a DataTable with at most one row, holding one column per record name.
- [`getDataTable()`](#getdatatable) &mdash; Returns an archived blob record as a DataTable.
- [`getDataTableExpanded()`](#getdatatableexpanded) &mdash; Returns an archived blob record as a DataTable with its subtables loaded and attached to their rows.

<a name="getnumeric" id="getnumeric"></a>
<a name="getNumeric" id="getNumeric"></a>
### `getNumeric()`

Returns archived numeric records.

#### Signature

-  It accepts the following parameter(s):
    - `$names` (`string`|`string[]`) &mdash;
       One or more record names.

- *Returns:*  `float`|`array` &mdash;
    An array indexed by site ID and period (each only when the result is indexed by it),
                    then record name; a row with data also holds a `_metadata` entry. Only when one name is
                    queried, the result is not indexed and there is no data, `0.0` is returned instead.

<a name="getdatatablefromnumeric" id="getdatatablefromnumeric"></a>
<a name="getDataTableFromNumeric" id="getDataTableFromNumeric"></a>
### `getDataTableFromNumeric()`

Returns archived numeric records as a DataTable with at most one row, holding one column per record name.

When the result is indexed by site or period, returns a DataTable\Map indexed by site ID, then period.

#### Signature

-  It accepts the following parameter(s):
    - `$names` (`string`|`string[]`) &mdash;
       One or more record names.

- *Returns:*  [`DataTable`](../../Piwik/DataTable.md)|[`Map`](../../Piwik/DataTable/Map.md) &mdash;
    A DataTable, or a DataTable\Map when the result is indexed by site or period.

<a name="getdatatable" id="getdatatable"></a>
<a name="getDataTable" id="getDataTable"></a>
### `getDataTable()`

Returns an archived blob record as a DataTable.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The record name.
    - `$idSubtable` (`int`|`string`|`null`) &mdash;
       The ID of the subtable to return, or `null` for the root table.

- *Returns:*  [`DataTable`](../../Piwik/DataTable.md)|[`Map`](../../Piwik/DataTable/Map.md) &mdash;
    A DataTable, or a DataTable\Map when the result is indexed by site or period.

<a name="getdatatableexpanded" id="getdatatableexpanded"></a>
<a name="getDataTableExpanded" id="getDataTableExpanded"></a>
### `getDataTableExpanded()`

Returns an archived blob record as a DataTable with its subtables loaded and attached to their rows.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The record name.
    - `$idSubtable` (`int`|`string`|`null`) &mdash;
       The ID of the subtable to start from, or `null` for the root table.
    - `$depth` (`int`|`null`) &mdash;
       The maximum depth of subtables to load, or `null` for all.
    - `$addMetadataSubtableId` (`bool`) &mdash;
       Whether to add the subtable ID to the row metadata.

- *Returns:*  [`DataTable`](../../Piwik/DataTable.md)|[`Map`](../../Piwik/DataTable/Map.md) &mdash;
    A DataTable, or a DataTable\Map when the result is indexed by site or period.

