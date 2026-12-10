#!/bin/bash
set -euo pipefail

echo ""
echo "=================================================================================================="
echo "Status: Existing System Update"
echo "This update will pull the latest code from the current branch and run the migrations and seeders"
echo "=================================================================================================="
echo ""

# Function to get current branch or fallback to 'main'
get_branch() {
    current_branch=$(git rev-parse --abbrev-ref HEAD 2>/dev/null)
    if [ -z "$current_branch" ]; then
        echo "main"
    else
        echo "$current_branch"
    fi
}

# On some Windows/Git-Bash setups (e.g. Laravel Herd) the bare `composer`/`php`
# commands aren't resolved from PATH even though composer.bat/php.bat are —
# fall back to the .bat shims when the plain command isn't found so the
# script keeps working there, while staying a no-op (uses the plain command)
# on Linux/macOS.
resolve_bin() {
    name="$1"
    # Probe by actually invoking it — `command -v` is unreliable for .bat
    # shims when this script runs under `sh` (MSYS bash in POSIX mode).
    if "$name" --version >/dev/null 2>&1; then
        echo "$name"
    elif "$name.bat" --version >/dev/null 2>&1; then
        echo "$name.bat"
    else
        echo "$name"
    fi
}

# Move to the root directory (assuming script is run from root/scripts)
cd "$(dirname "$0")/.."

COMPOSER_BIN=$(resolve_bin composer)
PHP_BIN=$(resolve_bin php)

branch_name=$(get_branch)
echo "Using branch: $branch_name"

# Pull latest code from current branch
echo "Pulling latest code from origin/$branch_name..."
before_pull_commit=$(git rev-parse HEAD)
git pull origin "$branch_name"
after_pull_commit=$(git rev-parse HEAD)

echo ""
echo "=================================================================================================="
echo "Composer..."
echo "=================================================================================================="
echo ""

# Check if composer.lock actually changed as part of this pull.
if git diff --name-only "$before_pull_commit" "$after_pull_commit" | grep -q 'composer.lock'; then
    echo "Detected changes in composer.lock. Running composer install..."
    $COMPOSER_BIN install --no-interaction --prefer-dist
else
    echo "No changes in composer.lock. Skipping composer install."
fi

# Run Laravel migrations
echo ""
echo "=================================================================================================="
echo "Running migrations..."
echo "=================================================================================================="
echo ""
$COMPOSER_BIN du
echo ""

echo "Running migrations..."
$PHP_BIN artisan migrate --force

# Run seeders
echo ""
echo "=================================================================================================="
echo "Running seeders..."
echo "=================================================================================================="
echo ""

echo "Seeding: PermissionCategoryTableSeeder..."
$PHP_BIN artisan db:seed --class=PermissionCategoryTableSeeder
echo "Seeding: PermissionTableSeeder..."
$PHP_BIN artisan db:seed --class=PermissionTableSeeder

echo ""
$PHP_BIN artisan optimize:clear

echo "=================================================================================================="
echo "Update completed successfully."
echo "=================================================================================================="
