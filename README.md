# Heartbeat Maintenance Mode

A production-ready WordPress plugin that adds a maintenance mode with a live ECG-style heartbeat monitor in the admin bar.

## Features

- ✅ **Maintenance Mode**: Enable/disable maintenance mode from WordPress admin
- ✅ **Live Heartbeat Monitor**: Real-time ECG-style animation in the admin bar
- ✅ **Status Awareness**: Red glow when active, green when inactive
- ✅ **Quick Toggle**: Click the heartbeat indicator to toggle maintenance mode
- ✅ **HTTP 503 Status**: Proper status codes and Retry-After headers
- ✅ **Admin Access**: Admins can still view the site normally
- ✅ **Responsive**: Mobile-safe admin bar rendering
- ✅ **Accessible**: Respects reduced motion preferences

## Installation

1. Upload the `heartbeat-maintenance-mode` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to Tools → Maintenance Mode to configure settings
4. Use the heartbeat indicator in the admin bar to quickly toggle maintenance mode

## How the Heartbeat Animation Works

### Technical Implementation

The heartbeat animation uses **SVG path animation** with CSS keyframes to create a realistic ECG monitor effect:

1. **SVG Path**: A custom path defines the ECG line shape with characteristic spikes and valleys
2. **CSS Animation**: Keyframe animations control the stroke-dasharray and stroke-dashoffset properties to create a "drawing" effect
3. **Gradient Strokes**: Different gradients for active (red) and inactive (green) states
4. **Glow Effect**: SVG filters create the neon/glowing effect with feGaussianBlur
5. **Performance**: Pure CSS/SVG animation (no JavaScript) ensures smooth, lightweight performance

### Animation Details

- **Duration**: 2 seconds per heartbeat cycle
- **Effect**: Stroke-dasharray animation creates the "drawing" effect
- **Glow**: Filter-based glow that pulses with the heartbeat
- **Flicker**: Subtle flicker effect using pseudo-element animation for medical equipment realism

### Status Colors

- **Red (#ff0040)**: Maintenance mode is ACTIVE
- **Green (#00ff40)**: Maintenance mode is INACTIVE

Colors change dynamically via JavaScript when toggled, updating the SVG gradient reference without page reload.

## File Structure

```
heartbeat-maintenance-mode/
├── heartbeat-maintenance-mode.php    # Main plugin file
├── includes/
│   ├── class-maintenance-handler.php # Maintenance mode logic
│   ├── class-admin-bar-handler.php   # Admin bar integration
│   └── class-settings.php            # Settings page
├── assets/
│   ├── css/
│   │   └── admin-bar.css             # Admin bar styles & animations
│   └── js/
│       └── admin-bar.js              # Dynamic status updates
└── README.md                          # This file
```

## Usage

### Enable Maintenance Mode

1. **Via Settings Page**: Go to Tools → Maintenance Mode and check "Enable maintenance mode"
2. **Via Admin Bar**: Click the heartbeat indicator in the admin bar

### Configure Maintenance Page

1. Navigate to Tools → Maintenance Mode
2. Set custom title and message
3. Save changes

### Quick Toggle

Click the heartbeat indicator in the admin bar to instantly toggle maintenance mode on/off. The indicator color will change:
- **Red** = Maintenance mode active
- **Green** = Maintenance mode inactive

## Requirements

- WordPress 5.0+
- PHP 7.2+
- Modern browser with SVG and CSS3 support

## Browser Support

- Chrome/Edge: Full support
- Firefox: Full support
- Safari: Full support
- IE11: Basic functionality (animations may be limited)

## Accessibility

The plugin respects `prefers-reduced-motion` media query. Users who prefer reduced motion will see static colors instead of animations.

## Development

### Code Standards

- WordPress Coding Standards compliant
- PSR-4 autoloading structure
- Object-oriented architecture
- Namespaced classes
- Proper escaping and sanitization

### Hooks & Filters

The plugin uses standard WordPress hooks and follows best practices for extensibility.

## Support

For issues, feature requests, or contributions, please refer to the plugin repository.

## License

GPL v2 or later

## Changelog

### 1.0.0
- Initial release
- Maintenance mode functionality
- ECG-style heartbeat animation
- Admin bar integration
- Settings page
- AJAX toggle functionality

