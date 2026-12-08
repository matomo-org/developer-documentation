<small>Piwik\</small>

DbHelper
========

Contains database related helper functions.

Methods
-------

The class defines the following methods:

- [`tableExists()`](#tableexists) &mdash; Returns `true` if a table exists in the database, `false` if otherwise.
- [`createTable()`](#createtable) &mdash; Creates a new table in the database.
- [`addMaxExecutionTimeHintToQuery()`](#addmaxexecutiontimehinttoquery) &mdash; Limits the execution time of a SELECT query: adds a `MAX_EXECUTION_TIME` optimizer hint on MySQL and a `SET STATEMENT max_statement_time=.

<a name="tableexists" id="tableexists"></a>
<a name="tableExists" id="tableExists"></a>
### `tableExists()`

Returns `true` if a table exists in the database, `false` if otherwise.

#### Signature

-  It accepts the following parameter(s):
    - `$tableName` (`string`) &mdash;
       The name of the table to check for. Must be prefixed. Avoid using user input, as the name is matched with `LIKE`.

- *Returns:*  `bool` &mdash;
    True if the table exists.
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception)

<a name="createtable" id="createtable"></a>
<a name="createTable" id="createTable"></a>
### `createTable()`

Creates a new table in the database.

Example:
```
$tableDefinition = "`age` INT(11) NOT NULL AUTO_INCREMENT,
                    `name` VARCHAR(255) NOT NULL";

DbHelper::createTable('tablename', $tableDefinition);
``

#### Signature

-  It accepts the following parameter(s):
    - `$nameWithoutPrefix` (`string`) &mdash;
       The name of the table without any piwik prefix.
    - `$createDefinition` (`string`) &mdash;
       The table create definition
- It does not return anything or a mixed result.

<a name="addmaxexecutiontimehinttoquery" id="addmaxexecutiontimehinttoquery"></a>
<a name="addMaxExecutionTimeHintToQuery" id="addMaxExecutionTimeHintToQuery"></a>
### `addMaxExecutionTimeHintToQuery()`

Limits the execution time of a SELECT query: adds a `MAX_EXECUTION_TIME` optimizer hint on MySQL and a
`SET STATEMENT max_statement_time=.

.. FOR` prefix on MariaDB.

#### Signature

-  It accepts the following parameter(s):
    - `$sql` (`string`) &mdash;
       The complete query to limit; only a query that starts with `SELECT` is limited.
    - `$limit` (`float`) &mdash;
       The time limit in seconds; MySQL truncates it to whole milliseconds, MariaDB rounds it up to full seconds.

- *Returns:*  `string` &mdash;
    The limited query; unchanged if `$limit` is not bigger than 0, the query does not start with
               `SELECT` or the query already has a limit.

