# Changelog

## 0.10.10 - 2026-12-01

- Let an active AlphaSys controller own its plugin menu, catalogue and update actions without a duplicate TN collection screen.
- Preserve saved AlphaSys collection selections so TN can resume that collection if the AlphaSys controller is deactivated.

## 0.10.9 - 2026-11-22

- Prevent an uninstalled GitHub plugin from appearing as a card without a verified installable release.
- Reject curated Techn collection entries that do not match the verified release feed during publication.

## 0.10.8 - 2026-11-22

- Add TN Meeting Polls to the current Techn 27 collection and bundled registry.
- Keep the public collection list in sync with the published registry.

## 0.10.1 - 2026-11-15

- Restore WordPress.org update dates, download and rating counts, and release notes on Other plugin cards.
- Keep the detail lookup confined to explicit checks; ordinary screen rendering reads cached data only.

## 0.10.0 - 2026-11-15

- Add a published registry of Techn 26, AlphaSys 26 and Fusion 26 with one saved edition per collection on each site.
- Replace the Techn Plugins screen with a shared Plugin Catalogue interface, including Other installed plugins.
- Check subscribed GitHub releases, Fusion mirror packages and WordPress native update providers; preserve the selected update modal and resumable batch flow.
- Carry reviewed AlphaSys legacy updater hashes into the single controller for migration from the separate controller.

## 0.9.7 - 2026-11-14

- Recognise the installed List of Values 1.4 package by its original Chris Chatterton author header for the first Techn-managed beta update.
- Bound this legacy identity to version 1.4 and keep all other plugin identities unchanged.

## 0.9.6 - 2026-11-14

- Remove the redundant Manual checks only label from the controller status line.

## 0.9.5 - 2026-11-14

- Remove the redundant GitHub column from Updates available. The available version still links to release notes.

## 0.9.4 - 2026-11-14

- Remove the unused Settings tab.

## 0.9.3 - 2026-11-03

- Keep the controller's AJAX responses valid when an active theme prints output during WordPress bootstrap.
- Explain malformed controller responses and expired sessions with actionable messages.

## 0.9.2 - 2026-10-10

- Support exclusive plugins: hide uninstalled entries and require manual first installation; preserve installed lifecycle and update management.
- Publish and validate the boolean exclusive exception independently of domain restrictions and readiness.

## 0.9.1 - 2026-10-04

- Close the check dialog after a successful check, including controller-first results, and focus the refreshed Updates available tab.
- Keep incomplete checks and errors visible.

## 0.9.0 - 2026-10-04

- Restore public JSON catalogue checking: one download per click, no GitHub API/token or per-repository scanning on WordPress.
- Evaluate the controller entry first and stop for its update; otherwise process all entries from the same JSON.
- Preserve shared local released/installed versions, installed state and alpha/beta; retain previous records on failed checks.
- Make catalogue publication mandatory for every stable feature-plugin/controller release.
- Add targeted publisher verification with --repo and --expect-version, preserving other verified entries.

## 0.8.1 - 2026-10-04

- Check the initiating controller’s stable release first on every manual check.
- If newer, verify and list only that controller update, then stop before listing or checking other repositories.
- Continue to shared repository discovery only when the controller is current; failed controller verification stops with previous metadata retained.
- Keep updates explicit: update the controller, then click Check for updates again.

## 0.8.0 - 2026-10-04

- Share one `github-cchatterton` table across both controllers, recording repository, author, released version, local version, installed state and alpha/beta.
- Check fresh GitHub API metadata on every click; remove cooldowns, timed ignore lists, stored backoff and the separate full-audit control.
- Batch up to 100 repositories and release versions per authenticated GraphQL request; retain public REST support without a token.
- Reuse unchanged verified package metadata across brands; inspect only new or changed release assets and retain last-good results on failures.
- Synchronise local installation state after checks and native plugin actions; preserve manual-only operation and separate branded catalogues.

## 0.7.1 - 2026-10-04

- Persist learned other-author/non-plugin exclusions for 24 hours, with rule-change invalidation and an explicit full recheck.
- Use the canonical public stable-release tag for known identities; reuse verified immutable releases without downloading unchanged ZIPs.
- Verify only new versions and keep installed/library checks working independently of new-repository API quotas.
- Process up to five short transitions per browser request to reduce WordPress bootstrap overhead.
- Cover fifteen rapid releases and quota-exhausted discovery with regression tests.

## 0.7.0 - 2026-10-04

- Check for updates now enumerates GitHub releases directly; new plugins and releases no longer wait for catalogue publication.
- Inspect released ZIPs without executing code; verify brand, identity, version, domain policy and checksum.
- Refresh the library and installed update notices as each package verifies, preserving previous results on failure.
- Add bounded progress steps, interruption recovery, quota retry timing and an optional server-side GitHub token.
- Keep all scans explicitly user-driven, including row actions; no cron, background polling or navigation-triggered scan.
- Retain static catalogue publishing for older controller versions and release audits.

## 0.6.0 - 2026-10-04

- Discover public stable plugins from verified owner and package authorship without per-plugin registration; keep reviewed exceptions and identity pins.
- Make checks strictly manual, remove old schedules on upgrade, and disable generic force-check and background discovery paths.
- Refresh available capabilities and installed update status together while respecting cooldowns, locks, backoff and last-good metadata.
- Withdraw excluded capabilities and their controller-owned stale update notices without touching unrelated providers.
- Add publisher and WordPress regression tests and document the explicit publication workflow.

## 0.5.1 - 2026-10-03

- Refresh the Techn catalogue during WordPress native forced update checks so newly published plugin releases appear in the standard update flow.
- Read the published catalogue through GitHub's contents API and decode both API and raw JSON responses to avoid stale raw-content cache results.
- Force explicit manual catalogue checks to bypass the recent-success cooldown and show installed/latest versions on catalogue cards.

## 0.5.0 - 2026-09-26

- Read domain restrictions from plugin release headers via the verified catalogue. Show all catalogue plugins on localhost. Accept new approved same-brand catalogue entries without controller releases; keep executable legacy trust bundled.

## 0.4.5 - 2026-09-26

- Support exact localhost allowlist entries alongside domain/subdomain restrictions.

## 0.4.4 - 2026-09-26

- Remove the redundant Update discovery heading and introductory text from Settings.

## 0.4.3 - 2026-09-26

- Promote the controller to Alpha following standards and single-site/multisite verification.
- Set bundled catalogue readiness to non-beta; retain the 0.4.2 card cleanup and 0.4.1 lifecycle grouping fixes.

## 0.4.2 - 2026-09-26

- Remove the catalogue heading/search toolbar.
- Remove redundant catalogue card status strips, including Not installed, Active and Installed/inactive. Group headings and state-specific actions already convey lifecycle state.
- Retain version requirements, Beta chips and compatibility warnings.

## 0.4.1 - 2026-09-26

- Add Installed between Active and Available; keep beta installed plugins in Installed and retain their chip.
- Active cards offer Deactivate; Installed cards offer Activate and Delete; uninstalled Available/Beta cards offer Install. Updates remain on Updates available.
- Render refreshed state through authenticated AJAX instead of fetching potentially cached page HTML. Preserve successful action feedback if the refresh fails.

## 0.4.0 - 2026-09-26

- Replace the Installed tab with Updates available; retain the full catalogue.
- Add card activation/deactivation and confirmed deletion, with network scope and active-site deletion protection.
- Enforce configured domain allowlists for catalogue visibility and managed downloads.
- Remove Manage plugin and place small Beta chips at the bottom-right of cards.

## 0.3.0 - 2026-09-26

- Group catalogue cards into Active plugins, inactive/non-installed Available plugins, and inactive/non-installed Beta plugins.
- Keep active beta plugins in Active and show a Beta chip in cards and the installed list.
- Add explicit boolean beta metadata, validate published values and use bundled defaults for older cached catalogues.
- Mark the ten migrated Techn plugins non-beta; all other Techn entries and all AlphaSys entries except the migrated AS Local CSS remain beta until reviewed against the new standards.
- Keep search working across groups and hide sections with no matching cards.
- Preserve PHP 7.4 compatibility and existing installation/update behaviour.

## 0.2.0 - 2026-09-26

- Split installed and available versions into separate columns; link available versions to release notes and add a GitHub column.
- Remove per-row checks, update-management text, setup notices, persistent success/history panels and settings recovery/status sections.
- Simplify catalogue cards by removing repeated brand banners and author labels.
- Add modal checking feedback and animated, per-plugin update progress with concise completion results and expandable failures.
- Refresh lists in place; retain interruption recovery and compact access to unresolved results.
- Add keyboard focus handling, reduced-motion styling, disabled selection explanations and selection-aware update controls.
- Preserve PHP 7.4 compatibility, separate brand catalogues and network-free metadata rendering.

## 0.1.2 - 2026-09-26

- Support PHP 7.4 to match the minimum PHP version for WordPress 7.0.
- Replace PHP 8-only union return declarations with equivalent PHPDoc types without changing updater behaviour.
- Align the client installation contract with PHP 7.4 compatibility.

## 0.1.1 - 2026-09-26

- Accept explicitly audited alternative legacy updater hashes per file, including TN User Management 1.8 from the initial migration site.
- Retain exact-file trust and fail closed for any unknown updater implementation.
- Add ten-plugin migration validation and a bootstrap install compatibility guard.

## 0.1.0 - 2026-09-26

- Add a Techn-only verified plugin catalogue with Installed, Catalogue and Settings views.
- Add background/manual discovery with durable metadata, atomic locking and retry backoff.
- Integrate native WordPress updates, inactive plugins, checksummed packages and resumable batches.
- Add audited legacy-updater suppression and migration status without replacing feature plugins on activation.
- Publish the version 1 client bootstrap contract and controller recovery instructions.
