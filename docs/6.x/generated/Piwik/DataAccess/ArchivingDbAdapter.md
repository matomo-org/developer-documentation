<small>Piwik\DataAccess\</small>

ArchivingDbAdapter
==================

Wraps a database adapter for archiving queries.

Only pass `SELECT` queries: on MariaDB, the hint is inserted before the first `SELECT` in any statement.

Methods
-------

The class defines the following methods:

- [`query()`](#query) &mdash; Executes an SQL `SELECT` query and returns the statement.
- [`fetchAll()`](#fetchall) &mdash; Executes an SQL `SELECT` statement and returns all rows.
- [`fetchRow()`](#fetchrow) &mdash; Executes an SQL `SELECT` statement and returns the first row.
- [`fetchOne()`](#fetchone) &mdash; Executes an SQL `SELECT` statement and returns the first column of the first row.
- [`fetchAssoc()`](#fetchassoc) &mdash; Executes an SQL `SELECT` statement and returns all rows indexed by the first selected column.

<a name="query" id="query"></a>
<a name="query" id="query"></a>
### `query()`

Executes an SQL `SELECT` query and returns the statement. See the class description for why only `SELECT`
queries may be passed.

#### Signature

-  It accepts the following parameter(s):
    - `$sql` (`string`) &mdash;
       The SQL query.
    - `$params` (`mixed`) &mdash;
       Optionally an array of values to bind in the query.

- *Returns:*  `mixed` &mdash;
    The statement returned by the database adapter.

<a name="fetchall" id="fetchall"></a>
<a name="fetchAll" id="fetchAll"></a>
### `fetchAll()`

Executes an SQL `SELECT` statement and returns all rows.

#### Signature

-  It accepts the following parameter(s):
    - `$sql` (`string`) &mdash;
       The SQL query.
    - `$params` (`mixed`) &mdash;
       Optionally an array of values to bind in the query.

- *Returns:*  `array` &mdash;
    The result rows.

<a name="fetchrow" id="fetchrow"></a>
<a name="fetchRow" id="fetchRow"></a>
### `fetchRow()`

Executes an SQL `SELECT` statement and returns the first row.

#### Signature

-  It accepts the following parameter(s):
    - `$sql` (`string`) &mdash;
       The SQL query.
    - `$params` (`mixed`) &mdash;
       Optionally an array of values to bind in the query.

- *Returns:*  `array`|`false` &mdash;
    The first row, `false` if there is none.

<a name="fetchone" id="fetchone"></a>
<a name="fetchOne" id="fetchOne"></a>
### `fetchOne()`

Executes an SQL `SELECT` statement and returns the first column of the first row.

#### Signature

-  It accepts the following parameter(s):
    - `$sql` (`string`) &mdash;
       The SQL query.
    - `$params` (`mixed`) &mdash;
       Optionally an array of values to bind in the query.

- *Returns:*  `string`|`int`|`float`|`null`|`false` &mdash;
    The first column of the first row, or `false` if there is none.

<a name="fetchassoc" id="fetchassoc"></a>
<a name="fetchAssoc" id="fetchAssoc"></a>
### `fetchAssoc()`

Executes an SQL `SELECT` statement and returns all rows indexed by the first selected column.

#### Signature

-  It accepts the following parameter(s):
    - `$sql` (`string`) &mdash;
       The SQL query.
    - `$params` (`mixed`) &mdash;
       Optionally an array of values to bind in the query.

- *Returns:*  `array` &mdash;
    The rows indexed by the first selected column.

