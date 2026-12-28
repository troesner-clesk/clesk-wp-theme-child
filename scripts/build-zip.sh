#!/usr/bin/env bash
# Builds build/clesk-wp-theme-child.zip for Appearance > Themes > Add Theme > Upload Theme.
set -euo pipefail

cd "$(dirname "$0")/.."

rm -rf build
mkdir -p build/clesk-wp-theme-child/components
cp style.css custom.css functions.php screenshot.png README.md LICENSE build/clesk-wp-theme-child/
(cd build && zip -rqX clesk-wp-theme-child.zip clesk-wp-theme-child -x '*.DS_Store')
rm -rf build/clesk-wp-theme-child
echo "build/clesk-wp-theme-child.zip (version $(sed -n 's/^Version: *//p' style.css))"
