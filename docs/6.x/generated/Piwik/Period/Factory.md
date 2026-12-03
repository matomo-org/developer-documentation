<small>Piwik\Period\</small>

Factory
=======

Creates Period instances using the values used for the 'period' and 'date' query parameters.

## Custom Periods

Plugins can define their own period factories to define new period types, in addition
to "day", "week", "month", "year" and "range". Custom period factories are not part of the
plugin API yet: the methods a factory implements may change.

To define a new period type:

1. create a new period class that derives from {@see \Piwik\Period}.
2. extend this class in a new PeriodFactory class and put it in /path/to/piwik/plugins/MyPlugin/PeriodFactory.php

Period name collisions:

If two plugins try to handle the same period label, the first one encountered will
be used. In other words, avoid using another plugin's period label.

Methods
-------

The abstract class defines the following methods:

- [`build()`](#build) &mdash; Creates a new Period instance from a period label and a date.
- [`makePeriodFromQueryParams()`](#makeperiodfromqueryparams) &mdash; Creates a Period instance using a period, date and timezone.

<a name="build" id="build"></a>
<a name="build" id="build"></a>
### `build()`

Creates a new Period instance from a period label and a date. Throws if the period type is not enabled for the
API.

#### Signature

-  It accepts the following parameter(s):
    - `$period` (`string`) &mdash;
       `"day"`, `"week"`, `"month"`, `"year"`, `"range"`.
    - `$date` ([`Date`](../../Piwik/Date.md)|`string`) &mdash;
       A date within the period or the range of dates.
    - `$timezone` (`string`) &mdash;
       Timezone used for `range` periods, for `lastN`, `previousN` and `from,to` dates, and by custom period factories.
- It returns a [`Period`](../../Piwik/Period.md) value.

<a name="makeperiodfromqueryparams" id="makeperiodfromqueryparams"></a>
<a name="makePeriodFromQueryParams" id="makePeriodFromQueryParams"></a>
### `makePeriodFromQueryParams()`

Creates a Period instance using a period, date and timezone.

#### Signature

-  It accepts the following parameter(s):
    - `$timezone` (`string`) &mdash;
       The timezone used to resolve relative dates (`'now'`, `'today'`, `'lastWeek'`, ...) and range periods; UTC if empty.
    - `$period` (`string`) &mdash;
       The period string: `"day"`, `"week"`, `"month"`, `"year"`, `"range"`.
    - `$date` (`string`|[`Date`](../../Piwik/Date.md)) &mdash;
       The date or date range string. Can be a special value including `'now'`, `'today'`, `'yesterday'`, `'yesterdaySameTime'`.
- It returns a [`Period`](../../Piwik/Period.md) value.

