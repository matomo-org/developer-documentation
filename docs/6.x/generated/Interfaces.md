Interfaces
==========

This is a complete list of available interfaces:

- [`Piwik\Archive\ArchiveQuery`](Piwik/Archive/ArchiveQuery.md) &mdash; Query interface for reading archived data, as returned by [Archive::build()](/api-reference/Piwik/Archive#build).
- [`Piwik\Auth`](Piwik/Auth.md) &mdash; Base interface for authentication implementations.
- [`Piwik\DataTable\DataTableInterface`](Piwik/DataTable/DataTableInterface.md) &mdash; The common interface of [DataTable](/api-reference/Piwik/DataTable) and [Map](/api-reference/Piwik/DataTable/Map).
- [`Piwik\Http\HttpCodeException`](Piwik/Http/HttpCodeException.md) &mdash; Interface for exceptions whose code is sent as the HTTP status code of a UI, API or tracking response.
- [`Piwik\Log\LoggerInterface`](Piwik/Log/LoggerInterface.md) &mdash; Proxy interface for \Psr\Log\LoggerInterface.
- [`Piwik\Plugins\Diagnostics\Diagnostic\Diagnostic`](Piwik/Plugins/Diagnostics/Diagnostic/Diagnostic.md) &mdash; Performs a diagnostic on the system or Piwik.
- [`Piwik\View\ViewInterface`](Piwik/View/ViewInterface.md) &mdash; Rendering interface for all "view" types.
