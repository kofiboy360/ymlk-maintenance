# YMLK Maintenance

Branded, interactive maintenance / coming-soon page for WordPress. It picks up each site's logo, name and photo, lets chosen roles (Administrators and Shop Managers by default) sign in to view the site before launch, and creates secret preview links for clients. Settings → YMLK Maintenance.

Developed by [YMLK Technologies](https://ymlktechnologies.com).

## Install

Download the latest zip from `dist/` and upload it in **WordPress → Plugins → Add New → Upload Plugin**.

## Automatic updates

Every site with this plugin reads `update.json` from this public repository and shows new versions on its Plugins page like any other update.

## Releasing a new version

1. Change the code in `ymlk-maintenance/` and raise the version number in the plugin header (and version constant).
2. Build `dist/ymlk-maintenance-<version>.zip` (the zip contains the `ymlk-maintenance/` folder).
3. Update `update.json` (`version`, `package`, `released`, `changelog`) and push to `main`.

Every site checks `update.json` about twice a day; "Check for updates" on the Plugins page checks immediately.
