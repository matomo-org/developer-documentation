<small>Piwik\Scheduler\Schedule\</small>

Monthly
=======

Monthly class is used to schedule tasks every month.

Methods
-------

The class defines the following methods:

- [`setHour()`](#sethour) &mdash; Sets the hour of the day on which the task should be executed. Inherited from [`Schedule`](../../../Piwik/Scheduler/Schedule/Schedule.md)
- [`setTimezone()`](#settimezone) &mdash; By setting a timezone you make sure the scheduled task will be run at the requested time in the given timezone. Inherited from [`Schedule`](../../../Piwik/Scheduler/Schedule/Schedule.md)
- [`factory()`](#factory) &mdash; Returns a new Schedule instance using a string description of the scheduled period type and a string description of the day within the period to execute the task on. Inherited from [`Schedule`](../../../Piwik/Scheduler/Schedule/Schedule.md)

<a name="sethour" id="sethour"></a>
<a name="setHour" id="setHour"></a>
### `setHour()`

Sets the hour of the day on which the task should be executed.

#### Signature

-  It accepts the following parameter(s):
    - `$hour` (`int`) &mdash;
       Must be `>= 0` and `< 24`.
- It does not return anything or a mixed result.
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception) &mdash; If the current scheduled period is **hourly** or if `$hour` is invalid.

<a name="settimezone" id="settimezone"></a>
<a name="setTimezone" id="setTimezone"></a>
### `setTimezone()`

By setting a timezone you make sure the scheduled task will be run at the requested time in the
given timezone. This is useful for instance in case you want to make sure a task runs at midnight in a website's
timezone.

Only daily, weekly and monthly schedules apply it, using the full hours of the timezone's offset on 1 January,
so daylight saving time and 30 or 45 minute offsets are not taken into account.

#### Signature

-  It accepts the following parameter(s):
    - `$timezone` (`string`) &mdash;
       The timezone identifier, eg 'Europe/Berlin'.
- It does not return anything or a mixed result.

<a name="factory" id="factory"></a>
<a name="factory" id="factory"></a>
### `factory()`

Returns a new Schedule instance using a string description of the scheduled period type
and a string description of the day within the period to execute the task on.

#### Signature

-  It accepts the following parameter(s):
    - `$periodType` (`string`) &mdash;
       The scheduled period type. Can be `'hourly'`, `'daily'`, `'weekly'`, or `'monthly'`.
    - `$periodDay` (`bool`|`false`|`int`|`string`) &mdash;
       A string describing the day within the scheduled period to execute the task on. Only valid for week and month periods. If `'weekly'` is supplied for `$periodType`, this should be a day of the week, for example, `'monday'` or `'tuesday'`. If `'monthly'` is supplied for `$periodType`, this can be a numeric day in the month or a day in one week of the month. For example, `12`, `23`, `'first sunday'` or `'fourth tuesday'`.

- *Returns:*  [`Hourly`](../../../Piwik/Scheduler/Schedule/Hourly.md)|[`Daily`](../../../Piwik/Scheduler/Schedule/Daily.md)|[`Weekly`](../../../Piwik/Scheduler/Schedule/Weekly.md)|[`Monthly`](../../../Piwik/Scheduler/Schedule/Monthly.md) &mdash;
    
- It throws one of the following exceptions:
    - [`Exception`](http://php.net/class.Exception)

