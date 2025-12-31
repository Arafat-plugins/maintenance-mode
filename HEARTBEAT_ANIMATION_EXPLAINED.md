# Heartbeat Animation Explained

## Overview

The heartbeat animation creates a realistic ECG (Electrocardiogram) monitor effect using pure SVG and CSS, without any canvas or external libraries. The animation is lightweight, performant, and visually impressive.

## Technical Architecture

### 1. SVG Path Definition

The ECG line is drawn using an SVG `<path>` element with a custom `d` attribute that defines the heart monitor waveform:

```svg
<path d="M0,10 L5,10 L6,5 L7,10 L8,10 L9,15 L10,10 ..." />
```

This path creates:
- **Baseline** (y=10): The resting heart rate line
- **Spikes**: Upward spikes (lower y values like 5, 6) represent heartbeats
- **Valleys**: Downward dips (higher y values like 15) represent the recovery phase
- **Smooth transitions**: Between beats with gradual curves

### 2. Gradient Strokes

Two different gradients define the color schemes:

**Active (Red):**
```svg
<linearGradient id="hmmGradientActive">
  <stop offset="0%" style="stop-color:#ff0040" />   <!-- Bright red -->
  <stop offset="50%" style="stop-color:#ff3366" />  <!-- Softer red -->
  <stop offset="100%" style="stop-color:#ff0040" /> <!-- Bright red -->
</linearGradient>
```

**Inactive (Green):**
```svg
<linearGradient id="hmmGradientInactive">
  <stop offset="0%" style="stop-color:#00ff40" />   <!-- Bright green -->
  <stop offset="50%" style="stop-color:#33ff66" />  <!-- Softer green -->
  <stop offset="100%" style="stop-color:#00ff40" /> <!-- Bright green -->
</linearGradient>
```

The gradient creates a subtle color variation along the line for visual depth.

### 3. Glow Effect (SVG Filter)

The neon glow is achieved using SVG filters:

```svg
<filter id="hmmGlow">
  <feGaussianBlur stdDeviation="1.5" result="coloredBlur"/>
  <feMerge>
    <feMergeNode in="coloredBlur"/>      <!-- Blurred shadow -->
    <feMergeNode in="SourceGraphic"/>    <!-- Original line -->
  </feMerge>
</filter>
```

This creates:
1. A blurred copy of the line (glow)
2. The original sharp line on top
3. Combined effect = glowing line

### 4. CSS Animation (The Heartbeat Effect)

The animation uses `stroke-dasharray` and `stroke-dashoffset` to create a "drawing" effect:

```css
@keyframes hmm-heartbeat-active {
  0%, 100% {
    stroke-dasharray: 0, 100;      /* No dash, full gap */
    stroke-dashoffset: 0;           /* Start position */
    filter: brightness(1) drop-shadow(...);
  }
  25% {
    stroke-dasharray: 25, 100;      /* 25% visible, 75% gap */
    stroke-dashoffset: -10;         /* Shift left */
    filter: brightness(1.1) drop-shadow(...); /* Brighter */
  }
  50% {
    stroke-dasharray: 50, 100;      /* 50% visible */
    stroke-dashoffset: -25;
    filter: brightness(1.2) drop-shadow(...); /* Brightest */
  }
  75% {
    stroke-dasharray: 75, 100;      /* 75% visible */
    stroke-dashoffset: -50;
    filter: brightness(1.1) drop-shadow(...);
  }
}
```

**How it works:**
- `stroke-dasharray: X, 100` means "X units visible, 100 units total pattern"
- As X increases, more of the path becomes visible (like drawing)
- `stroke-dashoffset` shifts the pattern to create smooth progression
- `brightness()` and `drop-shadow()` create pulsing glow effect

### 5. Flicker Effect (Medical Equipment Realism)

A subtle flicker is added using a pseudo-element:

```css
.hmm-heartbeat-container::before {
  content: '';
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.03), transparent);
  animation: hmm-flicker 3s ease-in-out infinite;
}
```

This creates a gentle light sweep across the monitor, mimicking real medical equipment.

## Animation Timeline

Each heartbeat cycle is **2 seconds**:

```
0.0s ────────────────────────────────────────────── Baseline (idle)
0.5s ──────▲────────────────────────────────────── First spike
1.0s ────────────────▲──────────────────────────── Second spike (main beat)
1.5s ────────────────────────────────▲──────────── Recovery spike
2.0s ────────────────────────────────────────────── Back to baseline (repeat)
```

The animation loops infinitely, creating a continuous heartbeat.

## Performance Optimization

1. **GPU Acceleration**: Uses CSS transforms that trigger GPU acceleration
2. **No JavaScript**: Pure CSS animation = zero JS overhead
3. **Small SVG**: Optimized path with minimal points
4. **Efficient Filters**: SVG filters are hardware-accelerated in modern browsers
5. **Reduced Motion**: Respects `prefers-reduced-motion` for accessibility

## Color Science

### Red (Active State)
- **#ff0040**: Bright neon red (#ff0040 = RGB(255, 0, 64))
- **Psychological effect**: Alert, attention-grabbing
- **Medical association**: Critical/active monitoring

### Green (Inactive State)
- **#00ff40**: Bright neon green (#00ff40 = RGB(0, 255, 64))
- **Psychological effect**: Safe, stable, normal
- **Medical association**: Healthy/normal vital signs

## Dynamic Status Updates

When maintenance mode is toggled via JavaScript:

1. **Class Update**: Container gets `hmm-status-active` or `hmm-status-inactive`
2. **Gradient Switch**: SVG path stroke changes from one gradient to another
3. **Instant Update**: No page reload needed
4. **Smooth Transition**: CSS handles the visual transition

## Browser Compatibility

- **Chrome/Edge**: Full support, hardware-accelerated
- **Firefox**: Full support, hardware-accelerated
- **Safari**: Full support, hardware-accelerated
- **IE11**: Basic functionality (animations may be slower)

## Accessibility Features

```css
@media (prefers-reduced-motion: reduce) {
  /* Removes animations, shows static colors */
  .hmm-ecg-line {
    animation: none !important;
  }
}
```

Users with motion sensitivity see static colors instead of animations.

## Mathematical Precision

The path coordinates are carefully calculated:
- **Spike height**: 5-10 units from baseline (y=10)
- **Spike width**: 1-2 units
- **Spacing**: Varied for realistic irregular heartbeat
- **Smooth curves**: Using `L` (line) and coordinate transitions

This creates a medically accurate-looking ECG waveform.

## Visual Effects Summary

1. **Line Drawing**: CSS stroke-dasharray creates drawing effect
2. **Pulsing Glow**: Brightness + drop-shadow filter pulse
3. **Gradient Flow**: Color gradient moves along line
4. **Flicker Sweep**: Subtle light sweep across monitor
5. **Color Status**: Red/green indicates active/inactive state

All effects combine to create a premium, realistic heart monitor visualization.

