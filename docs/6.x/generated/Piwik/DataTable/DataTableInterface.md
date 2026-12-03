<small>Piwik\DataTable\</small>

DataTableInterface
==================

The common interface of [DataTable](/api-reference/Piwik/DataTable) and [Map](/api-reference/Piwik/DataTable/Map).

Methods
-------

The interface defines the following methods:

- [`getRowsCount()`](#getrowscount) &mdash; Returns the number of rows (for a DataTable) or contained tables (for a Map).
- [`queueFilter()`](#queuefilter) &mdash; Queues a filter to be run when [applyQueuedFilters()](/api-reference/Piwik/DataTable/DataTableInterface#applyqueuedfilters) is called.
- [`applyQueuedFilters()`](#applyqueuedfilters) &mdash; Applies all filters that were previously queued.
- [`filter()`](#filter) &mdash; Applies a filter to the table.
- [`multiFilter()`](#multifilter) &mdash; Invokes `$filter` with this table and every table in `$otherTables`.
- [`getFirstRow()`](#getfirstrow) &mdash; Returns the first row of a DataTable, or the first table of a Map.
- [`__toString()`](#__tostring) &mdash; Returns a string representation of the table for convenient viewing.
- [`enableRecursiveSort()`](#enablerecursivesort) &mdash; Enables recursive sorting, so sorting also sorts all subtables.
- [`renameColumn()`](#renamecolumn) &mdash; Renames a column in every row.
- [`deleteColumns()`](#deletecolumns) &mdash; Deletes several columns by name in every row.
- [`deleteRow()`](#deleterow) &mdash; Deletes a row by ID (for a DataTable) or a contained table by label (for a Map).
- [`deleteColumn()`](#deletecolumn) &mdash; Deletes a column by name in every row.
- [`getColumn()`](#getcolumn) &mdash; Returns all values of a column.
- [`getColumns()`](#getcolumns) &mdash; Returns the column names of the first row that has columns (for a Map, of the first table that has rows), assuming the other rows have the same columns.
- [`deleteRowsMetadata()`](#deleterowsmetadata) &mdash; Deletes row metadata by name in every row.

<a name="getrowscount" id="getrowscount"></a>
<a name="getRowsCount" id="getRowsCount"></a>
### `getRowsCount()`

Returns the number of rows (for a DataTable) or contained tables (for a Map).

#### Signature


- *Returns:*  `int` &mdash;
    The number of rows or tables.

<a name="queuefilter" id="queuefilter"></a>
<a name="queueFilter" id="queueFilter"></a>
### `queueFilter()`

Queues a filter to be run when [applyQueuedFilters()](/api-reference/Piwik/DataTable/DataTableInterface#applyqueuedfilters) is called.

#### Signature

-  It accepts the following parameter(s):
    - `$className` (`string`|`callable`) &mdash;
       The class name of the filter, eg. `'Limit'`, or a closure or array callable; a string is always used as a class name.
    - `$parameters` (`array`) &mdash;
       The parameters to give to the filter.
- It does not return anything or a mixed result.

<a name="applyqueuedfilters" id="applyqueuedfilters"></a>
<a name="applyQueuedFilters" id="applyQueuedFilters"></a>
### `applyQueuedFilters()`

Applies all filters that were previously queued.

#### Signature

- It does not return anything or a mixed result.

<a name="filter" id="filter"></a>
<a name="filter" id="filter"></a>
### `filter()`

Applies a filter to the table.

#### Signature

-  It accepts the following parameter(s):
    - `$className` (`string`|`callable`) &mdash;
       The class name of the filter, eg. `'Sort'`, or a closure or array callable; a string is always used as a class name.
    - `$parameters` (`array`) &mdash;
       The parameters to give to the filter.
- It does not return anything or a mixed result.

<a name="multifilter" id="multifilter"></a>
<a name="multiFilter" id="multiFilter"></a>
### `multiFilter()`

Invokes `$filter` with this table and every table in `$otherTables`. A Map instead invokes it for each of its
tables, with the table of the same label from each Map in `$otherTables`, or `null` if there is none.

#### Signature

-  It accepts the following parameter(s):
    - `$otherTables` (`array`) &mdash;
       The other tables to pass to the filter.
    - `$filter` (`callable`) &mdash;
       A function like `function (DataTable $thisTable, $otherTable1, $otherTable2) {}`.

- *Returns:*  `mixed` &mdash;
    The result of `$filter`, or for a Map an array of the results indexed by table label.

<a name="getfirstrow" id="getfirstrow"></a>
<a name="getFirstRow" id="getFirstRow"></a>
### `getFirstRow()`

Returns the first row of a DataTable, or the first table of a Map.

#### Signature


- *Returns:*  [`Row`](../../Piwik/DataTable/Row.md)|[`DataTable`](../../Piwik/DataTable.md)|[`Map`](../../Piwik/DataTable/Map.md)|`false` &mdash;
    `false` if there is none.

<a name="__tostring" id="__tostring"></a>
<a name="__toString" id="__toString"></a>
### `__toString()`

Returns a string representation of the table for convenient viewing.

#### Signature


- *Returns:*  `string` &mdash;
    The string representation.

<a name="enablerecursivesort" id="enablerecursivesort"></a>
<a name="enableRecursiveSort" id="enableRecursiveSort"></a>
### `enableRecursiveSort()`

Enables recursive sorting, so sorting also sorts all subtables.

#### Signature

- It does not return anything or a mixed result.

<a name="renamecolumn" id="renamecolumn"></a>
<a name="renameColumn" id="renameColumn"></a>
### `renameColumn()`

Renames a column in every row.

#### Signature

-  It accepts the following parameter(s):
    - `$oldName` (`string`) &mdash;
       The old column name.
    - `$newName` (`string`) &mdash;
       The new column name.
- It does not return anything or a mixed result.

<a name="deletecolumns" id="deletecolumns"></a>
<a name="deleteColumns" id="deleteColumns"></a>
### `deleteColumns()`

Deletes several columns by name in every row.

#### Signature

-  It accepts the following parameter(s):
    - `$columns` (`Piwik\DataTable\array&lt;string`|`Piwik\DataTable\int&gt;`) &mdash;
       The names of the columns to delete.
    - `$deleteRecursiveInSubtables` (`bool`) &mdash;
       Has no effect; subtables are always processed.
- It does not return anything or a mixed result.

<a name="deleterow" id="deleterow"></a>
<a name="deleteRow" id="deleteRow"></a>
### `deleteRow()`

Deletes a row by ID (for a DataTable) or a contained table by label (for a Map). A DataTable throws for an
unknown row ID; a Map ignores an unknown label.

#### Signature

-  It accepts the following parameter(s):
    - `$id` (`int`|`string`) &mdash;
       The row ID or table label.
- It does not return anything or a mixed result.

<a name="deletecolumn" id="deletecolumn"></a>
<a name="deleteColumn" id="deleteColumn"></a>
### `deleteColumn()`

Deletes a column by name in every row.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`|`int`) &mdash;
       The column name.
- It does not return anything or a mixed result.

<a name="getcolumn" id="getcolumn"></a>
<a name="getColumn" id="getColumn"></a>
### `getColumn()`

Returns all values of a column.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`|`int`) &mdash;
       The column name.

- *Returns:*  `array` &mdash;
    The column values.

<a name="getcolumns" id="getcolumns"></a>
<a name="getColumns" id="getColumns"></a>
### `getColumns()`

Returns the column names of the first row that has columns (for a Map, of the first table that has rows),
assuming the other rows have the same columns.

#### Signature


- *Returns:*  `array` &mdash;
    The column names.

<a name="deleterowsmetadata" id="deleterowsmetadata"></a>
<a name="deleteRowsMetadata" id="deleteRowsMetadata"></a>
### `deleteRowsMetadata()`

Deletes row metadata by name in every row.

#### Signature

-  It accepts the following parameter(s):
    - `$name` (`string`) &mdash;
       The metadata name.
    - `$deleteRecursiveInSubtables` (`bool`) &mdash;
       Has no effect; subtables are always processed.
- It does not return anything or a mixed result.

