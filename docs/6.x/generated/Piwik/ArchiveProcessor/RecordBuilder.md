<small>Piwik\ArchiveProcessor\</small>

RecordBuilder
=============

Inherit from this class to define archiving logic for one or more records.

Implement `getRecordMetadata()` to describe the records and `aggregate()` to compute them from log data.
Matomo derives the aggregation for week, month, year and range periods from the record metadata.

Properties
----------

This abstract class defines the following properties:

- [`$maxRowsInTable`](#$maxrowsintable) &mdash; Maximum number of rows kept in the top level of a table record, `null` for no limit unless the record sets one.
- [`$maxRowsInSubtable`](#$maxrowsinsubtable) &mdash; Maximum number of rows kept in each subtable of a table record, `null` for no limit unless the record sets one.
- [`$columnToSortByBeforeTruncation`](#$columntosortbybeforetruncation) &mdash; Column to sort by before rows are truncated to the row limits, `null` for the default.
- [`$columnAggregationOps`](#$columnaggregationops) &mdash; Aggregation operations indexed by column (or numeric record) name, used when aggregating over periods.

<a name="$maxrowsintable" id="$maxrowsintable"></a>
<a name="maxRowsInTable" id="maxRowsInTable"></a>
### `$maxRowsInTable`

Maximum number of rows kept in the top level of a table record, `null` for no limit unless the record sets one.

#### Signature

- It can be one of the following types:
    - `int`
    - `null`

<a name="$maxrowsinsubtable" id="$maxrowsinsubtable"></a>
<a name="maxRowsInSubtable" id="maxRowsInSubtable"></a>
### `$maxRowsInSubtable`

Maximum number of rows kept in each subtable of a table record, `null` for no limit unless the record sets one.

#### Signature

- It can be one of the following types:
    - `int`
    - `null`

<a name="$columntosortbybeforetruncation" id="$columntosortbybeforetruncation"></a>
<a name="columnToSortByBeforeTruncation" id="columnToSortByBeforeTruncation"></a>
### `$columnToSortByBeforeTruncation`

Column to sort by before rows are truncated to the row limits, `null` for the default.

#### Signature

- It can be one of the following types:
    - `string`
    - `int`
    - `null`

<a name="$columnaggregationops" id="$columnaggregationops"></a>
<a name="columnAggregationOps" id="columnAggregationOps"></a>
### `$columnAggregationOps`

Aggregation operations indexed by column (or numeric record) name, used when aggregating over periods.

#### Signature

- It can be one of the following types:
    - `array`
    - `null`

Methods
-------

The abstract class defines the following methods:

- [`__construct()`](#__construct) &mdash; Creates the RecordBuilder with optional defaults for the records it builds.
- [`isEnabled()`](#isenabled) &mdash; Returns whether this RecordBuilder should build its records for the given archive.
- [`buildFromLogs()`](#buildfromlogs) &mdash; Uses the protected `aggregate()` function to build records by aggregating log table data directly, then inserts them as archive data.
- [`buildForNonDayPeriod()`](#buildfornondayperiod) &mdash; Builds records by aggregating the records of the sub-periods (by default for every period longer than a day), then inserts them as archive data.
- [`getRecordMetadata()`](#getrecordmetadata) &mdash; Returns metadata for records primarily used when aggregating over non-day periods.
- [`aggregate()`](#aggregate) &mdash; Derived classes should define this method to aggregate log data for the archived period (by default only periods of a single day) and return the records to store indexed by record names, eg `['MyPlugin_MyRecord' => new DataTable()]`.
- [`insertBlobRecord()`](#insertblobrecord) &mdash; Serializes a table and stores it as a blob record.

<a name="__construct" id="__construct"></a>
<a name="__construct" id="__construct"></a>
### `__construct()`

Creates the RecordBuilder with optional defaults for the records it builds.

#### Signature

-  It accepts the following parameter(s):
    - `$maxRowsInTable` (`int`|`null`) &mdash;
       Maximum rows in the top level of table records, `null` for no limit unless the record sets one.
    - `$maxRowsInSubtable` (`int`|`null`) &mdash;
       Maximum rows in each subtable of table records, `null` for no limit unless the record sets one.
    - `$columnToSortByBeforeTruncation` (`string`|`null`) &mdash;
       Column to sort by before truncating rows, `null` for the default.
    - `$columnAggregationOps` (`array`|`null`) &mdash;
       Aggregation operations indexed by column (or numeric record) name, used when aggregating over periods.
    - `$columnToRenameAfterAggregation` (`array`|`null`) &mdash;
       Map of column names to their new names, applied to each sub-period table before summing; `null` for the core default, `[]` for none.

<a name="isenabled" id="isenabled"></a>
<a name="isEnabled" id="isEnabled"></a>
### `isEnabled()`

Returns whether this RecordBuilder should build its records for the given archive. Override it to
skip archiving, eg, when a feature is disabled for the site.

#### Signature

-  It accepts the following parameter(s):
    - `$archiveProcessor` ([`ArchiveProcessor`](../../Piwik/ArchiveProcessor.md)) &mdash;
       The processor of the archive being built; gives access to the site, period and segment (`getParams()`) and the LogAggregator.

- *Returns:*  `bool` &mdash;
    `true` to build the records, `false` to skip them.

<a name="buildfromlogs" id="buildfromlogs"></a>
<a name="buildFromLogs" id="buildFromLogs"></a>
### `buildFromLogs()`

Uses the protected `aggregate()` function to build records by aggregating log table data directly, then
inserts them as archive data.

#### Signature

-  It accepts the following parameter(s):
    - `$archiveProcessor` ([`ArchiveProcessor`](../../Piwik/ArchiveProcessor.md)) &mdash;
       The processor of the archive being built; gives access to the site, period and segment (`getParams()`) and the LogAggregator.
- It returns a `void` value.

<a name="buildfornondayperiod" id="buildfornondayperiod"></a>
<a name="buildForNonDayPeriod" id="buildForNonDayPeriod"></a>
### `buildForNonDayPeriod()`

Builds records by aggregating the records of the sub-periods (by default for every period longer than a day),
then inserts them as archive data.

#### Signature

-  It accepts the following parameter(s):
    - `$archiveProcessor` ([`ArchiveProcessor`](../../Piwik/ArchiveProcessor.md)) &mdash;
       The processor of the archive being built; gives access to the site, period and segment (`getParams()`) and the LogAggregator.
- It returns a `void` value.

<a name="getrecordmetadata" id="getrecordmetadata"></a>
<a name="getRecordMetadata" id="getRecordMetadata"></a>
### `getRecordMetadata()`

Returns metadata for records primarily used when aggregating over non-day periods. Every numeric/blob
record your RecordBuilder creates should have an associated piece of record metadata.

#### Signature

-  It accepts the following parameter(s):
    - `$archiveProcessor` ([`ArchiveProcessor`](../../Piwik/ArchiveProcessor.md)) &mdash;
       The processor of the archive being built; gives access to the site, period and segment (`getParams()`) and the LogAggregator.

- *Returns:*  `array` &mdash;
    The metadata of every record this RecordBuilder creates.

<a name="aggregate" id="aggregate"></a>
<a name="aggregate" id="aggregate"></a>
### `aggregate()`

Derived classes should define this method to aggregate log data for the archived period (by default only periods
of a single day) and return the records to store indexed by record names, eg
`['MyPlugin_MyRecord' => new DataTable()]`.

#### Signature

-  It accepts the following parameter(s):
    - `$archiveProcessor` ([`ArchiveProcessor`](../../Piwik/ArchiveProcessor.md)) &mdash;
       The processor of the archive being built; gives access to the site, period and segment (`getParams()`) and the LogAggregator.

- *Returns:*  `array` &mdash;
    DataTable|int|float|string> Record values indexed by their record name.

<a name="insertblobrecord" id="insertblobrecord"></a>
<a name="insertBlobRecord" id="insertBlobRecord"></a>
### `insertBlobRecord()`

Serializes a table and stores it as a blob record. Row limits and the sort column that are `null`
fall back to the values set on this RecordBuilder.

#### Signature

-  It accepts the following parameter(s):
    - `$archiveProcessor` ([`ArchiveProcessor`](../../Piwik/ArchiveProcessor.md)) &mdash;
       The processor of the archive being built; gives access to the site, period and segment (`getParams()`) and the LogAggregator.
    - `$recordName` (`string`) &mdash;
       The name of the record to store.
    - `$record` ([`DataTable`](../../Piwik/DataTable.md)) &mdash;
       The table to store.
    - `$maxRowsInTable` (`int`|`null`) &mdash;
       Maximum rows in the top level of the table.
    - `$maxRowsInSubtable` (`int`|`null`) &mdash;
       Maximum rows in each subtable.
    - `$columnToSortByBeforeTruncation` (`string`|`null`) &mdash;
       Column to sort by before truncating rows.
- It returns a `void` value.

