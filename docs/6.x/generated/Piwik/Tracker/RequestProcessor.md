<small>Piwik\Tracker\</small>

RequestProcessor
================

Base class for all tracker RequestProcessors.

## Concept: Request Metadata

RequestProcessors take a Tracker\Request object and based on its information, set request metadata.

Request metadata is information about the current tracking request, for example, whether
the request is for an existing visit or new visit, or whether the current visitor is a known
visitor, etc. It is used to control tracking behavior.

Request metadata is shared between RequestProcessors, so RequestProcessors can tweak each others
behavior, and thus, the behavior of the Tracker. Request metadata can be set and get using the
[Request::setMetadata()](/api-reference/Piwik/Tracker/Request#setmetadata) and [Request::getMetadata()](/api-reference/Piwik/Tracker/Request#getmetadata)
methods.

Each RequestProcessor lists the request metadata it computes and exposes in its class
documentation.

## The Tracking Process

When Piwik handles a single tracking request, it gathers all available RequestProcessors and
invokes their methods in sequence.

The first method called is [manipulateRequest()](/api-reference/Piwik/Tracker/RequestProcessor#manipulaterequest). By default this is a no-op, but
RequestProcessors can use it to manipulate tracker requests before they are processed.

The second method called is [processRequestParams()](/api-reference/Piwik/Tracker/RequestProcessor#processrequestparams). RequestProcessors should use
this method to compute request metadata and set visit properties using the tracking request.
An example includes the ActionRequestProcessor, which uses this method to determine the action
being tracked.

The third method called is [afterRequestProcessed()](/api-reference/Piwik/Tracker/RequestProcessor#afterrequestprocessed). RequestProcessors should
use this method to either compute request metadata/visit properties using other plugins'
request metadata, OR override other plugins' request metadata to tweak tracker behavior.
An example of the former can be seen in the GoalsRequestProcessor which uses the action
detected by the ActionsRequestProcessor to see if there are any action-matching goal
conversions. An example of the latter can be seen in the PingRequestProcessor, which on
ping requests, aborts conversion recording and new visit recording.

After these methods are called, either [onNewVisit()](/api-reference/Piwik/Tracker/RequestProcessor#onnewvisit) or [onExistingVisit()](/api-reference/Piwik/Tracker/RequestProcessor#onexistingvisit)
is called. Generally, plugins should favor defining Dimension classes instead of using these methods,
however sometimes it is not possible (as is the case with the CustomVariables plugin).

Finally, the [recordLogs()](/api-reference/Piwik/Tracker/RequestProcessor#recordlogs) method is called. In this method, RequestProcessors
should use the request metadata that was set (and maybe overridden) to insert whatever log data
they want.

## Extending The Piwik Tracker

Plugins that want to change the tracking process in order to track new data or change how
existing data is tracked can create RequestProcessors to accomplish.

_Note: If you only want to add tracked data to visits, actions or conversions, you should create
a [Dimension](/api-reference/Piwik/Columns/Dimension) class._

To create a new RequestProcessor, create a new class that derives from this one, and implement the
methods you need. Then put this class inside the `Tracker` directory of your plugin.

Final note: RequestProcessors are shared between tracking requests, and so, should ideally be
stateless. They are stored in DI, so they can contain references to other objects in DI, but
they shouldn't contain data that might change between tracking requests.

Methods
-------

The abstract class defines the following methods:

- [`manipulateRequest()`](#manipulaterequest) &mdash; This is the first method called when processing a tracker request.
- [`processRequestParams()`](#processrequestparams) &mdash; This is the second method called when processing a tracker request.
- [`afterRequestProcessed()`](#afterrequestprocessed) &mdash; This is the third method called when processing a tracker request.
- [`onNewVisit()`](#onnewvisit) &mdash; This method is called before recording a new visit.
- [`onExistingVisit()`](#onexistingvisit) &mdash; This method is called before updating an existing visit.
- [`recordLogs()`](#recordlogs) &mdash; This method is called last.

<a name="manipulaterequest" id="manipulaterequest"></a>
<a name="manipulateRequest" id="manipulateRequest"></a>
### `manipulateRequest()`

This is the first method called when processing a tracker request.

Derived classes can use this method to manipulate a tracker request before the request
is handled. Plugins could change the URL, add custom variables, etc.

#### Signature

-  It accepts the following parameter(s):
    - `$request` ([`Request`](../../Piwik/Tracker/Request.md)) &mdash;
       The tracking request. Use [Request::setParam()](/api-reference/Piwik/Tracker/Request#setparam) to change its parameters.
- It does not return anything or a mixed result.

<a name="processrequestparams" id="processrequestparams"></a>
<a name="processRequestParams" id="processRequestParams"></a>
### `processRequestParams()`

This is the second method called when processing a tracker request.

Derived classes should use this method to set request metadata based on the tracking
request alone. They should not try to access request metadata from other plugins,
since they may not be set yet.

Visit properties may already be set by processors that ran earlier: CoreHome sets the IP, the visitor ID and,
for a request that continues a visit, the values of that visit.

#### Signature

-  It accepts the following parameter(s):
    - `$visitProperties` ([`VisitProperties`](../../Piwik/Tracker/Visit/VisitProperties.md)) &mdash;
       The properties of the current visit.
    - `$request` ([`Request`](../../Piwik/Tracker/Request.md)) &mdash;
       The tracking request.

- *Returns:*  `bool` &mdash;
    If `true` the tracking request will be aborted.

<a name="afterrequestprocessed" id="afterrequestprocessed"></a>
<a name="afterRequestProcessed" id="afterRequestProcessed"></a>
### `afterRequestProcessed()`

This is the third method called when processing a tracker request.

Derived classes should use this method to set request metadata that needs request metadata
from other plugins, or to override request metadata from other plugins to change
tracking behavior.

When this method is called, you can assume all available request metadata from all plugins will be initialized
(but not at their final value). Also, for a request that continues a visit, the visit properties
([VisitProperties::getProperty()](/api-reference/Piwik/Tracker/Visit/VisitProperties#getproperty)) contain the values of that visit.

#### Signature

-  It accepts the following parameter(s):
    - `$visitProperties` ([`VisitProperties`](../../Piwik/Tracker/Visit/VisitProperties.md)) &mdash;
       The properties of the current visit.
    - `$request` ([`Request`](../../Piwik/Tracker/Request.md)) &mdash;
       The tracking request.

- *Returns:*  `bool` &mdash;
    If `true` the tracking request will be aborted.

<a name="onnewvisit" id="onnewvisit"></a>
<a name="onNewVisit" id="onNewVisit"></a>
### `onNewVisit()`

This method is called before recording a new visit. You can set/change visit information here
to change what gets inserted into `log_visit`.

Only implement this method if you cannot use a Dimension for the same thing.

Please note that the `onNewAction` hook in an action dimension is executed after this method.

#### Signature

-  It accepts the following parameter(s):
    - `$visitProperties` ([`VisitProperties`](../../Piwik/Tracker/Visit/VisitProperties.md)) &mdash;
       The properties of the visit that is about to be recorded.
    - `$request` ([`Request`](../../Piwik/Tracker/Request.md)) &mdash;
       The tracking request.
- It does not return anything or a mixed result.

<a name="onexistingvisit" id="onexistingvisit"></a>
<a name="onExistingVisit" id="onExistingVisit"></a>
### `onExistingVisit()`

This method is called before updating an existing visit. You can set/change visit information
here to change what gets recorded in `log_visit`.

Only implement this method if you cannot use a Dimension for the same thing.

Please note that the `onNewAction` hook in an action dimension is executed before this method.

#### Signature

-  It accepts the following parameter(s):
    - `$valuesToUpdate` (`array`) &mdash;
       &$valuesToUpdate The `log_visit` column values that will be updated.
    - `$visitProperties` ([`VisitProperties`](../../Piwik/Tracker/Visit/VisitProperties.md)) &mdash;
       The properties of the existing visit.
    - `$request` ([`Request`](../../Piwik/Tracker/Request.md)) &mdash;
       The tracking request.
- It does not return anything or a mixed result.

<a name="recordlogs" id="recordlogs"></a>
<a name="recordLogs" id="recordLogs"></a>
### `recordLogs()`

This method is called last. Derived classes should use this method to insert log data. They
should also only read request metadata, and not set it.

When this method is called, you can assume all request metadata have their final values. Also,
the visit properties will contain the values of the visitor's current visit, which are normally persisted to
the DB before this method is called.

#### Signature

-  It accepts the following parameter(s):
    - `$visitProperties` ([`VisitProperties`](../../Piwik/Tracker/Visit/VisitProperties.md)) &mdash;
       The properties of the current visit.
    - `$request` ([`Request`](../../Piwik/Tracker/Request.md)) &mdash;
       The tracking request.
- It does not return anything or a mixed result.

