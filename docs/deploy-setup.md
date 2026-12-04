# Deploying to hirtfamily.net/partner/

Pushing a version tag (`v1.0.0`, `v1.1.0`, …) on `main` runs `.github/workflows/deploy.yml`:
1. It checks the PHP and runs the feed tests.
2. It uploads the contents of `partner/` over SFTP.
3. It checks that `https://hirtfamily.net/partner/version.txt` shows the new version.
4. It makes a GitHub Release.

The upload only adds and overwrites files; it never deletes anything on the server.

## One-time setup

The SFTP login lands right in the folder served as hirtfamily.net/partner/, so the workflow uploads into the login folder itself. If that ever changes, set the variable `SFTP_REMOTE_DIR` to the path from the login folder. It must end in `partner`, so a wrong setting can't overwrite another folder.

Replace `YOUR_HOST` and `YOUR_PORT` below with your SFTP host and port.

### 1. Check the login

```bash
sftp -P YOUR_PORT YOUR_USER@YOUR_HOST
```

At the `sftp>` prompt, `ls` should list the current page's `index.php` (and the old `assets/` folder). Note the host key fingerprint it shows the first time you connect.

### 2. Record the server's host key

```bash
ssh-keyscan -p YOUR_PORT YOUR_HOST
```

This prints the server's public host key. It isn't a password or a secret. The workflow uses it to make sure it's talking to your real server before it sends the password. The `ssh-ed25519` line should match the fingerprint from step 1.

### 3. Make the `production` environment and its settings

```bash
gh api -X PUT repos/megahirt/hirtfamily-net-partner/environments/production
```

```bash
gh secret set SFTP_HOST --env production --repo megahirt/hirtfamily-net-partner
```

```bash
gh secret set SFTP_USER --env production --repo megahirt/hirtfamily-net-partner
```

```bash
gh secret set SFTP_PASSWORD --env production --repo megahirt/hirtfamily-net-partner
```

```bash
gh variable set SFTP_PORT --env production --repo megahirt/hirtfamily-net-partner --body "YOUR_PORT"
```

```bash
ssh-keyscan -p YOUR_PORT YOUR_HOST 2>/dev/null | gh secret set SFTP_KNOWN_HOSTS --env production --repo megahirt/hirtfamily-net-partner
```

`gh secret set` with no `--body` asks for the value, so it doesn't end up in your shell history. If you ever switch to an SSH key, set `SFTP_KEY` (the private key) instead of `SFTP_PASSWORD`.

To limit deploys to `main` and version tags:
1. Go to **Settings → Environments → production**.
2. Under **Deployment branches and tags**, choose **Selected branches and tags**.
3. Add `main` and the tag pattern `v*`.

### 4. Dry run

This lists what would be uploaded and changes nothing on the server:

```bash
gh workflow run deploy.yml --repo megahirt/hirtfamily-net-partner -f tag=main -f dry_run=true
```

Watch it under **Actions → Deploy**. The "Upload partner/ over SFTP" step lists every file it would send.

## Each release

```bash
git checkout main && git pull
```

```bash
git tag v1.0.0 && git push origin v1.0.0
```

To re-deploy a tag, run it by hand:

```bash
gh workflow run deploy.yml --repo megahirt/hirtfamily-net-partner -f tag=v1.0.0
```

To check what's live, open https://hirtfamily.net/partner/version.txt. It shows the version and the commit.

## Notes

- **The first deploy replaces the live page.** It overwrites the old `index.php`. The old template's `assets/` and old images stay on the server, unused, until you delete them.
- **Impact numbers:** refresh them with `php tools/update-impact.php`, commit `partner/data/impact.json`, then tag a new version.
- **Newsletters** live in `/sil/newsletters/`, outside `partner/`, so deploys don't touch them.
