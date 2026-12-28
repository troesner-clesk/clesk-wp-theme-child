#!/usr/bin/env bash
# Builds build/rohbau-child.zip for Appearance > Themes > Add Theme > Upload Theme.
set -euo pipefail

cd "$(dirname "$0")/.."

rm -rf build
mkdir -p build/rohbau-child/components
cp style.css custom.css functions.php screenshot.png README.md LICENSE build/rohbau-child/
(cd build && zip -rqX rohbau-child.zip rohbau-child -x '*.DS_Store')
rm -rf build/rohbau-child
echo "build/rohbau-child.zip (version $(sed -n 's/^Version: *//p' style.css))"
