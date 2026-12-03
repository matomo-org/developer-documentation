<small>Piwik\Tracker\</small>

LogTable
========

Base class for LogTables.

Put the class in the `Tracker` directory of your plugin so it is found automatically.

Methods
-------

The abstract class defines the following methods:

- [`getName()`](#getname) &mdash; Get the unprefixed database table name.
- [`getIdColumn()`](#getidcolumn) &mdash; Get the name of the column that represents the primary key.
- [`getColumnToJoinOnIdVisit()`](#getcolumntojoinonidvisit) &mdash; Get the name of the column that can be used to join a visit with another table.
- [`getColumnToJoinOnIdAction()`](#getcolumntojoinonidaction) &mdash; Get the name of the column that can be used to join an action with another table.
- [`getWaysToJoinToOtherLogTables()`](#getwaystojointootherlogtables) &mdash; If a table can neither be joined via idVisit nor idAction, it should be given a way to join with other tables so the log table can be joined via idvisit through a different table joins.
- [`shouldJoinWithSubSelect()`](#shouldjoinwithsubselect) &mdash; Defines whether this table should be joined via a subselect.
- [`getDateTimeColumn()`](#getdatetimecolumn) &mdash; Defines a column that stores the date/time at which time an entry was written or updated.
- [`getLinkTableToBeAbleToJoinOnVisit()`](#getlinktabletobeabletojoinonvisit) &mdash; Returns the name of a log table that allows to join on a visit.
- [`getPrimaryKey()`](#getprimarykey) &mdash; Get the names of the columns that represents the primary key.
- [`hasIdVisitorColumn()`](#hasidvisitorcolumn) &mdash; Defines if the log table holds an `idvisitor` column.

<a name="getname" id="getname"></a>
<a name="getName" id="getName"></a>
### `getName()`

Get the unprefixed database table name. For example 'log_visit' or 'log_action'.

#### Signature


- *Returns:*  `string` &mdash;
    The unprefixed table name.

<a name="getidcolumn" id="getidcolumn"></a>
<a name="getIdColumn" id="getIdColumn"></a>
### `getIdColumn()`

Get the name of the column that represents the primary key. For example "idvisit" or "idlink_va". If the table
does not have a unique ID for each row, you may choose a column that comes closest to it, for example "idvisit".

#### Signature


- *Returns:*  `string` &mdash;
    The column name, or an empty string if there is none.

<a name="getcolumntojoinonidvisit" id="getcolumntojoinonidvisit"></a>
<a name="getColumnToJoinOnIdVisit" id="getColumnToJoinOnIdVisit"></a>
### `getColumnToJoinOnIdVisit()`

Get the name of the column that can be used to join a visit with another table. This is the name of the column
that represents the "idvisit".

#### Signature


- *Returns:*  `string` &mdash;
    The column name, or an empty string if the table cannot be joined on idvisit.

<a name="getcolumntojoinonidaction" id="getcolumntojoinonidaction"></a>
<a name="getColumnToJoinOnIdAction" id="getColumnToJoinOnIdAction"></a>
### `getColumnToJoinOnIdAction()`

Get the name of the column that can be used to join an action with another table. This is the name of the column
that represents the "idaction".

#### Signature


- *Returns:*  `string` &mdash;
    The column name, or an empty string if the table cannot be joined on idaction.

<a name="getwaystojointootherlogtables" id="getwaystojointootherlogtables"></a>
<a name="getWaysToJoinToOtherLogTables" id="getWaysToJoinToOtherLogTables"></a>
### `getWaysToJoinToOtherLogTables()`

If a table can neither be joined via idVisit nor idAction, it should be given a way to join with other tables
so the log table can be joined via idvisit through a different table joins.

For this to work it requires the same column to be present in two tables. If for example you have a table
`log_foo_bar (idlogfoobar, idlogfoo)` and a table `log_foo(idlogfoo, idsite, idvisit)`, then you can in the
log table instance for `log_foo_bar` return `array('log_foo' => 'idlogfoo')`. This tells the core that a join
with that other log table is possible using the specified column.

A join declared here also wins over the generic idvisit/idaction join to the same partner table.
Partners are tried in join order starting with the FROM table, and the first partner that yields any
join is used, so a declared join does not replace a generic join to an earlier table: with `log_visit`
as the FROM table, a table declaring a join to `log_link_visit_action` is still joined to `log_visit`
on idvisit. Declare one when the generic join to that partner would be wrong, e.g. two tables that each
hold many rows per visit are joined 1:1 on the declared column instead of being multiplied on idvisit.
A table declaring joins to several available partners is joined to the first of them; before 6.0.0
the last one won.

Winning also means the partner's {@see shouldJoinWithSubSelect()} is not consulted for that pair,
since that wrapping belongs to the generic join. Declaring a join to a partner that asks for it,
`log_visit` being the only one in core, therefore drops the sub-select that partner would have
requested, which can change what a segmented query aggregates.

#### Signature


- *Returns:*  `Piwik\Tracker\array&lt;string,` &mdash;
    string> Maps the name of another log table to the column used to join with it.

<a name="shouldjoinwithsubselect" id="shouldjoinwithsubselect"></a>
<a name="shouldJoinWithSubSelect" id="shouldJoinWithSubSelect"></a>
### `shouldJoinWithSubSelect()`

Defines whether this table should be joined via a subselect. Return true if a complex join is needed. (eg when
having visits and needing actions, or when having visits and needing conversions, or vice versa).

Only consulted for the generic idvisit join: a partner reached through a join declared in
{@see getWaysToJoinToOtherLogTables()} is joined directly, whatever this returns.

#### Signature


- *Returns:*  `bool` &mdash;
    True if the table has to be joined via a sub-select.

<a name="getdatetimecolumn" id="getdatetimecolumn"></a>
<a name="getDateTimeColumn" id="getDateTimeColumn"></a>
### `getDateTimeColumn()`

Defines a column that stores the date/time at which time an entry was written or updated. Setting this
can help improve the performance of some archive queries. For example the log_link_visit_action table would define
server_time while log_visit would define visit_last_action_time.

#### Signature


- *Returns:*  `string` &mdash;
    The column name, or an empty string if there is none.

<a name="getlinktabletobeabletojoinonvisit" id="getlinktabletobeabletojoinonvisit"></a>
<a name="getLinkTableToBeAbleToJoinOnVisit" id="getLinkTableToBeAbleToJoinOnVisit"></a>
### `getLinkTableToBeAbleToJoinOnVisit()`

Returns the name of a log table that allows to join on a visit. Eg if there is a table "action", and it is not
joinable with "visit" table, it can return "log_link_visit_action" to be able to join the action table on visit
via this link table.

#### Signature


- *Returns:*  `string`|`null` &mdash;
    The unprefixed name of the link table, or null if none is needed.

<a name="getprimarykey" id="getprimarykey"></a>
<a name="getPrimaryKey" id="getPrimaryKey"></a>
### `getPrimaryKey()`

Get the names of the columns that represents the primary key. For example "idvisit" or "idlink_va". If the table
defines the primary key based on multiple columns, you must specify them all
(eg array('idvisit', 'idgoal', 'buster')).

#### Signature


- *Returns:*  `string[]` &mdash;
    The column names.

<a name="hasidvisitorcolumn" id="hasidvisitorcolumn"></a>
<a name="hasIdVisitorColumn" id="hasIdVisitorColumn"></a>
### `hasIdVisitorColumn()`

Defines if the log table holds an `idvisitor` column.

If set to yes, existing records are automatically updated when the visitor id changes during a visit.

#### Signature

- It returns a `bool` value.

