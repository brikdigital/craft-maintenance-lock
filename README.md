# Craft Maintenance Lock

Locks down the control panel during lengthy database operations such as deploys with complex project configs.

Plugin checks for a `.SYSTEM_LOCKDOWN` file in the `storage` folder, and if present, locks down the control panel.
