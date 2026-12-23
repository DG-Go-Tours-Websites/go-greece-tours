#!/usr/bin/env bash
# Deploy to the live Hostinger site. Usage: bash scripts/deploy.sh "message"
# Logs in with the SSH key ~/.ssh/hostinger_ed25519 (or GGT_SSH_KEY); GGT_SSH_PASSWORD='...' still works as a fallback.
# Server details come from .deploy.env (git-ignored). Neither the key nor a password is ever stored in the repo.
set -euo pipefail
cd "$(dirname "$0")/.."
source .deploy.env   # GGT_SSH_HOST, GGT_SSH_PORT, GGT_SSH_USER, GGT_REMOTE_APP, GGT_URL

KEY="${GGT_SSH_KEY:-$HOME/.ssh/hostinger_ed25519}"; ASK=""; trap '[ -n "$ASK" ] && rm -f "$ASK" || true' EXIT
if [ -n "${GGT_SSH_PASSWORD:-}" ]; then
  ASK="$(mktemp)"; printf '#!/bin/sh\necho "$GGT_SSH_PASSWORD"\n' > "$ASK"; chmod +x "$ASK"
  export SSH_ASKPASS="$ASK" SSH_ASKPASS_REQUIRE=force DISPLAY=x GGT_SSH_PASSWORD
  SSH=(ssh -p "$GGT_SSH_PORT" -o PubkeyAuthentication=no "$GGT_SSH_USER@$GGT_SSH_HOST")
elif [ -f "$KEY" ]; then
  SSH=(ssh -p "$GGT_SSH_PORT" -i "$KEY" -o IdentitiesOnly=yes -o BatchMode=yes "$GGT_SSH_USER@$GGT_SSH_HOST")
else
  echo "No SSH key at $KEY and no GGT_SSH_PASSWORD set" >&2; exit 1
fi
PHP=/opt/alt/php84/usr/bin/php

echo "== build assets"; npm run build >/dev/null
REMOTE_TAIL="$PHP \$(which composer) install --no-dev -o -n -q && $PHP artisan migrate --force && $PHP artisan images:import-seed && $PHP artisan optimize >/dev/null && (pkill -f '[l]sphp' || true) && (setsid nohup $PHP artisan source:import < /dev/null >> storage/logs/source-import.log 2>&1 &)"
if [ "${GGT_UPLOAD:-}" = "1" ]; then
  # The GitHub repo is private and the server has no GitHub login: upload the working tree (tracked + new files + public/build) as a tar.
  echo "== upload code + migrate"
  (git ls-files -co --exclude-standard; find public/build -type f) | sort -u | tar czf - -T - | "${SSH[@]}" "set -e; cd $GGT_REMOTE_APP && tar xzf - && (grep -q alt-php84 public/.htaccess || { printf 'AddHandler application/x-httpd-alt-php84___lsphp .php\n' | cat - public/.htaccess > public/.htaccess.new && mv public/.htaccess.new public/.htaccess; }) && $REMOTE_TAIL"
else
if [ -n "$(git status --porcelain)" ]; then git add -A && git commit -q -m "${1:-Update site}

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>"; fi
echo "== push"; git push -q origin main
echo "== upload build + pull + migrate"
tar czf - public/build | "${SSH[@]}" "set -e; cd $GGT_REMOTE_APP && git pull -q && tar xzf - && $PHP \$(which composer) install --no-dev -o -n -q && $PHP artisan migrate --force && $PHP artisan images:import-seed && $PHP artisan optimize >/dev/null && (pkill -f '[l]sphp' || true) && (setsid nohup $PHP artisan source:import < /dev/null >> storage/logs/source-import.log 2>&1 &)"
fi
echo "== live check"; curl -s -o /dev/null -w "%{http_code}\n" "$GGT_URL"
