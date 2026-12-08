#!/usr/bin/env python3
"""
Renders the Matomo entity diagram as HTML from information_schema exports.

Usage: render_diagram.py <columns.tsv> <indexes.tsv> <major_version> <version_label> <out.html>

The exports must come from a clean installation of the version being drawn (see install_schema.php).
Tables that are not assigned to a group are shown in an "Other" group.
"""
import html
import sys
from collections import OrderedDict

columns_file, indexes_file, major, version_label, out_file = sys.argv[1:6]

GROUPS = OrderedDict([
    ('Log data', ('#4a90c8', [
        'log_visit', 'log_link_visit_action', 'log_action', 'log_page_view_time', 'log_conversion',
        'log_conversion_item', 'log_bot_request',
    ])),
    ('Archive data', ('#d08a2b', [
        'archive_numeric_{year}_{month}', 'archive_blob_{year}_{month}', 'archive_invalidations',
        'archive_failures', 'archiving_metrics',
    ])),
    ('Websites, goals & segments', ('#3f9e6e', [
        'site', 'site_url', 'site_setting', 'goal', 'segment', 'custom_dimensions', 'annotations',
    ])),
    ('Users & reports', ('#8a63b8', [
        'user', 'user_token_auth', 'access', 'twofactor_recovery_code', 'user_language', 'user_dashboard',
        'report', 'report_subscriptions',
    ])),
    ('System', ('#6b7785', [
        'option', 'plugin_setting', 'plugin_trial_request', 'privacy_logdata_anonymizations', 'session',
        'locks', 'sequence', 'changes', 'brute_force_log', 'tracking_failure', 'logger_message',
        'log_profiling',
    ])),
])

tables = OrderedDict()
for line in open(columns_file):
    table, column, ctype, key, nullable = line.rstrip('\n').split('\t')
    tables.setdefault(table, {'columns': [], 'indexes': []})
    tables[table]['columns'].append((column, ctype, key, nullable))
for line in open(indexes_file):
    table, name, non_unique, cols = line.rstrip('\n').split('\t')
    tables[table]['indexes'].append((name, non_unique == '0', cols))

grouped = [t for _, (_, ts) in GROUPS.items() for t in ts]
unknown = [t for t in tables if t not in grouped]
if unknown:
    GROUPS['Other'] = ('#a05a5a', unknown)

primary_columns = {}
for t, data in tables.items():
    pk = next((cols for name, _, cols in data['indexes'] if name == 'PRIMARY'), '')
    primary_columns[t] = set(pk.split(',')) if pk else set()


def short_type(ctype):
    return ctype.replace(' UNSIGNED', '').replace(' ZEROFILL', '')


def table_html(name, color):
    data = tables[name]
    rows = []
    for column, ctype, key, nullable in data['columns']:
        if column in primary_columns[name]:
            icon = '<span class="i pk" title="primary key"></span>'
        elif nullable == 'NO':
            icon = '<span class="i nn" title="NOT NULL"></span>'
        else:
            icon = '<span class="i nu" title="NULL"></span>'
        rows.append(f'<div class="c">{icon}<b>{html.escape(column)}</b> <i>{html.escape(short_type(ctype))}</i></div>')
    idx = []
    for iname, unique, cols in data['indexes']:
        label = 'PRIMARY' if iname == 'PRIMARY' else iname
        cls = 'u' if unique and iname != 'PRIMARY' else ''
        idx.append(f'<div class="x {cls}">{html.escape(label)} <i>({html.escape(cols.replace(",", ", "))})</i></div>')
    return (f'<div class="t"><div class="h" style="background:{color}">{html.escape(name)}</div>'
            + ''.join(rows) + '<div class="ih">Indexes</div>' + ''.join(idx) + '</div>')


def height(name):
    d = tables[name]
    return 30 + 19 * len(d['columns']) + 22 + 18 * len(d['indexes']) + 16


# Lay out each group in its own band of columns; tables go into the currently shortest column.
bands = []
target_height = max(height(n) for n in tables)
for group, (color, names) in GROUPS.items():
    names = [n for n in names if n in tables]
    total = sum(height(n) for n in names)
    tallest = max(height(n) for n in names)
    band_height = target_height if group in ('Log data', 'Archive data', 'Websites, goals & segments') else target_height * 0.55
    n_cols = max(1, min(len(names), -(-total // int(band_height))))
    cols = [[] for _ in range(n_cols)]
    heights = [0] * n_cols
    for n in names:  # keep the documented order, fill shortest column
        i = heights.index(min(heights))
        cols[i].append(n)
        heights[i] += height(n)
    bands.append((group, color, cols))

body = []
for group, color, cols in bands:
    col_html = ''.join('<div class="col">' + ''.join(table_html(n, color) for n in col) + '</div>' for col in cols)
    body.append(f'<section><h2 style="border-color:{color};color:{color}">{html.escape(group)}</h2><div class="cols">{col_html}</div></section>')

page = f'''<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Matomo {major}.x database schema</title>
<style>
* {{ box-sizing: border-box; }}
body {{ margin: 0; padding: 22px 26px; background: #fff; font: 12px/1.2 "DejaVu Sans", Arial, sans-serif; color: #222; width: max-content; }}
header {{ display: flex; align-items: baseline; gap: 28px; margin-bottom: 6px; }}
header h1 {{ font-size: 22px; margin: 0; }}
header .sub {{ color: #555; font-size: 13px; }}
.legend {{ display: flex; gap: 18px; color: #444; font-size: 12px; margin-left: auto; }}
.legend span {{ display: inline-flex; align-items: center; gap: 5px; }}
main {{ display: flex; flex-wrap: wrap; column-gap: 34px; row-gap: 10px; align-items: flex-start; max-width: 3300px; }}
section h2 {{ font-size: 15px; margin: 10px 0 10px; padding-bottom: 4px; border-bottom: 3px solid; }}
.cols {{ display: flex; gap: 16px; align-items: flex-start; }}
.col {{ display: flex; flex-direction: column; gap: 16px; }}
.t {{ border: 1px solid #9fb3c8; border-radius: 4px; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.18); min-width: 190px; overflow: hidden; }}
.h {{ color: #fff; font-weight: bold; font-size: 13px; padding: 6px 9px; }}
.c {{ padding: 2px 9px; height: 19px; white-space: nowrap; display: flex; align-items: center; }}
.c b {{ font-weight: normal; margin-right: 6px; }}
.c i, .x i {{ font-style: normal; color: #7a7a7a; }}
.ih {{ background: #e4e8ec; color: #555; font-weight: bold; font-size: 11px; padding: 4px 9px; margin-top: 3px; }}
.x {{ padding: 2px 9px 2px 9px; white-space: nowrap; font-size: 11px; height: 18px; }}
.x.u::after {{ content: " unique"; color: #3f9e6e; font-size: 10px; }}
.x:last-child {{ padding-bottom: 6px; height: 22px; }}
.i {{ display: inline-block; width: 10px; height: 10px; margin-right: 7px; flex: none; }}
.pk {{ background: #e8b80c; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); width: 9px; height: 9px; }}
.nn {{ background: #5aa0d6; transform: rotate(45deg) scale(.75); }}
.nu {{ border: 1.5px solid #5aa0d6; transform: rotate(45deg) scale(.75); }}
</style></head>
<body>
<header>
  <h1>Matomo {major}.x database schema</h1>
  <div class="sub">Schema of a clean installation of Matomo {html.escape(version_label)} with the plugins enabled by default (premium plugins are not included). Table names are shown without the table prefix.</div>
  <div class="legend"><span><span class="i pk"></span>primary key</span><span><span class="i nn"></span>NOT NULL</span><span><span class="i nu"></span>NULL</span></div>
</header>
<main>{''.join(body)}</main>
</body></html>
'''
open(out_file, 'w').write(page)
print(f'{len(tables)} tables written to {out_file}')
