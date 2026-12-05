# SENA WordPress source

This repository tracks the custom SENA theme, its ACF field JSON and the SENA Content plugin together. The plugin provides the watch catalogue, content settings, field registration, import tools and client role. Deploy the theme and plugin from the same revision.

## Tracked

- `wp-content/themes/sena/`
- `wp-content/plugins/sena-content/`
- Repository configuration and this guide

WordPress core, third-party plugins (including ACF PRO), `wp-config.php`, uploads, database exports, local scripts and the original `sena-watch/` source folder are excluded. Install and maintain WordPress and a licensed ACF PRO separately.

## Daily development

From the WordPress root:

```powershell
git switch main
git pull --ff-only
git switch -c feature/describe-the-change
# Edit and test the local theme/plugin.
git diff
git add wp-content/themes/sena wp-content/plugins/sena-content
git diff --cached
git commit -m "Describe the change"
git push -u origin feature/describe-the-change
```

Review and merge the branch into `main`. Keep unrelated changes in separate commits. Review staged changes before committing.

## ACF and database changes

Saving a database-managed group in ACF writes its definition to the theme's `acf-json/` directory. Commit that JSON with related template changes. On another environment, use **ACF → Field Groups → Sync available** when shown. Check location rules that target specific page IDs, because IDs may differ between independent WordPress installs. PHP-registered page groups are already versioned in the plugin/theme schema.

Git does not transfer page text, product records, purchase URLs, site settings values, users, orders or uploaded media. Migrate the database/uploads separately when provisioning another environment. Do not overwrite live client content with a local database during routine code deployments. Preserve existing ACF names and keys when changing field structure.

## New environment

1. Install WordPress and ACF PRO separately.
2. Copy/clone the repository's theme and plugin into the matching `wp-content` directories.
3. Activate SENA Content and the SENA theme.
4. For an existing site, migrate its database/uploads with a normal WordPress migration and update domain URLs. For a fresh demo installation only, **Tools → SENA Setup** can seed original content.
5. Sync changed ACF groups if offered, check page location rules, then test.

## Deployment

Start with a staging site. Deploy only `wp-content/themes/sena/` and `wp-content/plugins/sena-content/` from the reviewed revision; preserve production `wp-config.php`, third-party plugins, uploads and database. Git pushes do not automatically deploy anything. Add hosting-specific deployment automation only after the host, repository and deployment access are configured.

See the theme's `README.md` for the client editing guide and verification limits.
