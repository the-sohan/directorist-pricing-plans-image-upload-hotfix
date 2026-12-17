# Directorist Image Upload and FAQ Hotfix

Temporary WordPress plugin for Directorist listing forms.

- Fixes the `Invalid field` error when submitting listing images with Directorist Pricing Plans.
- Displays the selected or assigned Pricing Plan's image limit in the listing uploader, including OneListing template overrides.
- Fixes FAQ reordering when TinyMCE is unavailable and gives the drag icon a pointer cursor.

## Install or upgrade

1. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin** and upload the 1.2.0 ZIP.
2. If the Pricing Plans Image Upload Hotfix is already installed, choose **Replace current with uploaded** and verify **Directorist Image Upload and FAQ Hotfix** is active. If the separate FAQ Drag-and-Drop Hotfix is installed, deactivate it.
3. Verify a listing under a plan with a finite image limit. Confirm the uploader displays the plan limit, submit with an image, and reopen the listing to verify the saved image.

Keep Directorist and the affected extensions active. The image hotfix keeps the existing upload permissions, file checks, and Pricing Plans submission validation in place. Once the relevant permanent fixes are installed, deactivate the hotfix and repeat the affected listing flows.

License: GPL-3.0-or-later.
