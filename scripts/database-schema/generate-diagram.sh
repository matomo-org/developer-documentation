#!/usr/bin/env bash
#
# Regenerates the entity diagram of the database schema guide (app/public/img/<major>.x/matomo-entity-diagram.png).
#
# It installs a clean schema of the given Matomo checkout (core and the plugins enabled by default) into a
# scratch MySQL database, reads the tables, columns and indexes from information_schema, renders them as HTML
# and takes a screenshot with headless Chrome. The checkout's own config and database are never changed: the
# installer runs against a copy of its config in a temporary user path, and the scratch database is dropped
# afterwards.
#
# Usage: generate-diagram.sh <matomo_checkout> <major_version> [<output.png>]
#   <matomo_checkout>  a Matomo checkout of the version to draw, with composer dependencies installed and a
#                      working config/config.ini.php (only its database credentials are used)
#   <major_version>    5, 6, ... (selects the default output path)
# Set MATOMO_CONFIG to read the database credentials from another config.ini.php (for example when the
# checkout is a git worktree without a config of its own).
#
# Requires: php, mysql client, python3, google-chrome (or $CHROME), ImageMagick (convert).
#
set -euo pipefail

matomo=$(cd "$1" && pwd)
major=$2
script_dir=$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)
out=${3:-$script_dir/../../app/public/img/$major.x/matomo-entity-diagram.png}
chrome=${CHROME:-google-chrome}
db="matomo_schema_diagram_$major"
config=${MATOMO_CONFIG:-$matomo/config/config.ini.php}
host=; user=

tmp=$(mktemp -d)
trap 'rm -rf "$tmp"; mysql -h"$host" -u"$user" -e "DROP DATABASE IF EXISTS \`$db\`" 2>/dev/null || true' EXIT

read_db_setting() { sed -n '/^\[database\]/,/^\[/p' "$config" | grep -m1 "^$1 *=" | sed -E 's/^[^=]+= *"?([^"]*)"?.*$/\1/'; }
host=$(read_db_setting host); user=$(read_db_setting username)
MYSQL_PWD=$(read_db_setting password); export MYSQL_PWD

# scratch config: a copy of the checkout's config pointing at the scratch database, with the default plugins only
mkdir -p "$tmp/userpath/config" "$tmp/userpath/tmp"; chmod 700 "$tmp"
python3 -I - "$config" "$matomo/config/global.ini.php" "$tmp/userpath/config/config.ini.php" "$db" <<'PY'
import re, sys
local, global_ini, out, dbname = sys.argv[1:5]
s = open(local).read()
g = open(global_ini).read()
def set_in_database(s, key, value):
    head, sep, rest = s.partition('[database]')
    section_end = re.search(r'^\[', rest, re.M)
    section, tail = (rest[:section_end.start()], rest[section_end.start():]) if section_end else (rest, '')
    section, n = re.subn(rf'^{key}\s*=.*$', f'{key} = "{value}"', section, count=1, flags=re.M)
    if not n:
        section = section.rstrip('\n') + f'\n{key} = "{value}"\n\n'
    return head + sep + section + tail
s = set_in_database(s, 'dbname', dbname)
s = set_in_database(s, 'tables_prefix', '')
defaults = [l for l in re.search(r'^\[Plugins\]\s*\n(.*?)^\[', g, re.M | re.S).group(1).splitlines() if l.startswith('Plugins[]')]
s = re.sub(r'^\[Plugins\]\s*\n.*?(?=^\[|\Z)', '', s, flags=re.M | re.S)
s = re.sub(r'^\[PluginsInstalled\]\s*\n.*?(?=^\[|\Z)', '', s, flags=re.M | re.S)
s = s.rstrip() + '\n\n[Plugins]\n' + '\n'.join(defaults) + '\n'
open(out, 'w').write(s)
PY
chmod 600 "$tmp/userpath/config/config.ini.php"

mysql -h"$host" -u"$user" -e "DROP DATABASE IF EXISTS \`$db\`; CREATE DATABASE \`$db\` CHARACTER SET utf8mb4"
php "$script_dir/install_schema.php" "$matomo" "$db" "$tmp/userpath" > "$tmp/install.log"

mysql -h"$host" -u"$user" -N -B -e "SELECT TABLE_NAME, COLUMN_NAME, UPPER(COLUMN_TYPE), COLUMN_KEY, IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='$db' ORDER BY TABLE_NAME, ORDINAL_POSITION" > "$tmp/columns.tsv"
mysql -h"$host" -u"$user" -N -B -e "SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, GROUP_CONCAT(CONCAT(COLUMN_NAME, IF(SUB_PART IS NULL,'',CONCAT('(',SUB_PART,')')), IF(COLLATION='D',' DESC','')) ORDER BY SEQ_IN_INDEX) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA='$db' GROUP BY TABLE_NAME, INDEX_NAME, NON_UNIQUE ORDER BY TABLE_NAME, INDEX_NAME='PRIMARY' DESC, INDEX_NAME" > "$tmp/indexes.tsv"

version=$(grep -oP "const VERSION = '\K[^']+" "$matomo/core/Version.php")
python3 -I "$script_dir/render_diagram.py" "$tmp/columns.tsv" "$tmp/indexes.tsv" "$major" "$version" "$tmp/diagram.html"
"$chrome" --headless=new --disable-gpu --no-sandbox --hide-scrollbars --window-size=4000,4000 --screenshot="$tmp/raw.png" "file://$tmp/diagram.html" 2>/dev/null
convert "$tmp/raw.png" -trim -bordercolor white -border 20 -strip "$out"
echo "$(cut -f1 "$tmp/columns.tsv" | sort -u | wc -l) tables of Matomo $version drawn to $out"
