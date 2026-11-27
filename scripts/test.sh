#!/usr/bin/env bash
# Builds a throwaway Drupal site, installs the module and runs its tests.
# Usage: scripts/test.sh <core constraint> <empty target directory>
set -euo pipefail

core="$1"
site="$2"
module="$(cd "$(dirname "$0")/.." && pwd)"

composer create-project "drupal/recommended-project:${core}" "$site" --no-interaction
cd "$site"
composer config allow-plugins true
composer require --dev "drupal/core-dev:${core}" --with-all-dependencies --no-interaction

# Some core packages ship without the test framework.
if [ ! -d web/core/tests ]; then
  composer reinstall drupal/core --prefer-source --no-interaction
fi

mkdir -p web/modules/contrib/native_material
tar -C "$module" --exclude=.git -cf - . | tar -C web/modules/contrib/native_material -xf -

SIMPLETEST_DB="sqlite://localhost/${PWD}/test.sqlite" \
SIMPLETEST_BASE_URL="http://localhost" \
  vendor/bin/phpunit -c web/core web/modules/contrib/native_material/tests
