# Installation Instructions

## Quick Install

1. **Upload Plugin**
   - Copy the entire `heartbeat-maintenance-mode` folder to `/wp-content/plugins/`
   - Ensure the folder structure is maintained

2. **Activate Plugin**
   - Go to WordPress Admin → Plugins
   - Find "Heartbeat Maintenance Mode"
   - Click "Activate"

3. **Configure Settings**
   - Navigate to **Tools → Maintenance Mode**
   - Customize title and message (optional)
   - Enable/disable maintenance mode as needed

## Admin Bar Usage

Once activated, you'll see a **50px × 10px heartbeat indicator** in the WordPress admin bar (top right).

- **Red heartbeat** = Maintenance mode is ACTIVE
- **Green heartbeat** = Maintenance mode is INACTIVE
- **Click the indicator** to toggle maintenance mode instantly

## File Permissions

Ensure the following directories are writable:
- `/wp-content/plugins/heartbeat-maintenance-mode/`

No special file permissions required beyond standard WordPress plugin requirements.

## Uninstall

To completely remove the plugin:

1. Deactivate the plugin
2. Delete the plugin folder
3. Optionally remove the option from database:
   ```sql
   DELETE FROM wp_options WHERE option_name = 'hmm_maintenance_mode';
   DELETE FROM wp_options WHERE option_name = 'hmm_maintenance_title';
   DELETE FROM wp_options WHERE option_name = 'hmm_maintenance_message';
   ```

## Troubleshooting

**Heartbeat indicator not showing?**
- Ensure you're logged in as an administrator
- Check that admin bar is enabled in your profile settings
- Clear browser cache

**Maintenance page not displaying?**
- Verify maintenance mode is enabled in settings
- Check that you're not logged in as admin (admins see site normally)
- Clear WordPress cache if using caching plugins

**Animations not working?**
- Ensure your browser supports CSS3 and SVG
- Check browser console for JavaScript errors
- Try disabling other plugins to check for conflicts

