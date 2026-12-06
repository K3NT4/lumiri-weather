# Publishing Lumiri Weather

The WordPress.org listing, plugin directory, main file and text domain use the
`spelhubben-weather` identifier. Keep those identifiers for upgrades.

## GitHub setup

- Protect `main` with pull requests, resolved review threads and the required
  Quality checks. Require branches to be up to date and block direct pushes,
  force pushes and deletion. Release-tag creation is restricted to repository
  administrators. Separate rules make `v*` tags immutable after creation.
- Configure the `wordpress-org` environment with a required reviewer and
  administrative bypass disabled. Keep `SVN_USERNAME` and `SVN_PASSWORD` there
  after the credential migration. The deployment review is the approval to
  release. With one maintainer, the repository currently requires a PR and CI
  without an independent PR reviewer.
- Both workflows dispatch from protected `main`. Limit the environment to
  `main` for repository-wide enforcement. If it also permits `v*`, the two
  workflows still reject tag refs, but that environment policy would also admit
  some other workflow embedded in a tag, subject to reviewer approval.
- For a credential migration, run **Deploy to WordPress.org** on `main` in
  **verify** mode. Confirm that GitHub first reports a pending review by the
  configured reviewer. Approve only that verification job. It checks for the
  presence of both secrets without printing their values, contacting SVN or
  executing a publish action. Use the environment secrets listing to verify
  the migrated names. Remove obsolete repository-level credentials and rerun
  the check to establish that the job succeeds using only environment secrets.
  The check verifies delivery to the runner. WordPress.org validates the
  credentials on an authenticated SVN write.

## Release procedure

1. Freeze the candidate. Verify the packaged plugin, stable version, site
   upgrades, all CI jobs, and the WordPress.org assets. Keep internal security
   documents, LocalWP, and development tools outside the distributed package.
2. Obtain the release owner's explicit approval. Merge the reviewed release
   into protected `main`, keeping the guarded workflows in the result. Confirm
   the final Git tree and package match the approved candidate. Record the
   previous WordPress.org stable version and SVN revision.
3. Tag the exact selected `main` commit `vX.Y.Z`. Dispatch **Deploy to
   WordPress.org** on `main` in **publish** mode using that tag. The workflow
   verifies that the immutable tag points to the exact dispatched commit and
   agrees with the plugin header, the version constant and the readme's Stable
   tag. It runs the release checks first, then waits for environment approval
   before exposing credentials to the deploy job.
4. Approve the deployment only after confirming the version and commit in the
   run. Complete WordPress.org Release Confirmation if enabled. Wait for the
   update API to offer the release after WordPress.org review, then verify the
   download, an existing installation's update, and the catalog assets.
5. Publish the release announcement and any security note once the update is
   offered. Update the roadmap and close the relevant issue and milestone after
   checking the published deliverables.

Use **Update WordPress.org assets (no release)** on `main` for a standalone
readme or asset correction. Type the slug and obtain environment approval.
It requires the Stable tag to exist in `main`'s history and WordPress.org's
update API to offer that version.

If staging or deployment fails, cancel pending GitHub jobs or withhold
WordPress.org confirmation. For a regression after distribution, coordinate
with the WordPress.org Plugins Team and prepare a versioned corrective release
that retains any security fixes. Preserve the deployed Git and SVN tags.
