# Vendor Dependencies Workflow (BonoHost PHAR Limitation)

BonoHost has the PHP PHAR extension disabled, and Composer itself runs as a
`.phar` file — so Composer cannot run on BonoHost at all, for any PHP
version. This isn't a version mismatch to work around; it's a hard "no" on
that server. The fix: build `vendor/` somewhere that *can* run Composer,
commit it to git, and BonoHost only ever needs `git pull` — it never runs
Composer itself.

`vendor/` is intentionally tracked in this repo (see the comment in
`.gitignore`) specifically because of this constraint. That's a deliberate
exception to the usual "never commit vendor/" rule, not an oversight.

## On your own machine (needs real internet access — this step cannot be done in a sandboxed/restricted environment)

Open a terminal (Git Bash, on Windows) and run:

```bash
git clone https://github.com/samfozzy/okatakyie-marketplace.git
cd okatakyie-marketplace/4-backend

php -v
# Confirm 8.2 or newer. If not, install PHP separately before continuing -
# your local machine's PHP version is what determines the vendor/ build,
# not BonoHost's (which is a separate, unrelated concern once vendor/
# exists as pre-built files).

composer install --no-dev --optimize-autoloader
```

`--no-dev` matters here specifically: it skips testing/debugging packages
that add size and are never needed in production, keeping the folder
you're about to commit as small as reasonably possible.

## Commit and push vendor/

This is the step the original plan was missing, and it would have failed
silently without it: `.gitignore` previously excluded `/4-backend/vendor/`
entirely, so a plain `git add .` would have skipped the whole folder with
no error or warning — you'd have believed it pushed successfully, and
BonoHost would still have found `vendor/` missing. That exclusion has now
been removed from `.gitignore` in the repo, so a normal commit will pick
`vendor/` up correctly:

```bash
git add -A
git commit -m "Build vendor/ locally - BonoHost cannot run Composer (PHAR disabled)"
git push origin main
```

If your local clone is from *before* this `.gitignore` fix, pull first:

```bash
git pull origin main
```

## On BonoHost

Now `git pull` (or however you're getting code onto the server — cPanel
Git Version Control, or a fresh clone if this is first deploy) brings
`vendor/` along with everything else. No `composer install` needed there
at all — skip that step entirely in `5-BONOHOST-GO-LIVE-RUNBOOK.md`
wherever it's mentioned.

## Keeping vendor/ in sync going forward

Any time `composer.json` changes (a new package added, a version bumped),
repeat the "on your own machine" steps above and push again — `vendor/`
needs to be rebuilt and re-committed every time, since it's not
regenerated automatically the way it would be if Composer could run
directly on the server.

## A note on repo size

Committing `vendor/` does make the repository noticeably larger than a
typical Laravel project (dependencies add tens of megabytes). That's an
accepted tradeoff here, not a mistake — it's the standard, well-established
workaround for exactly this situation (Composer unavailable on the
deployment target), not something specific to this project. If BonoHost's
PHP configuration ever changes to allow PHAR, this whole workflow becomes
unnecessary and `vendor/` can be un-tracked again.
