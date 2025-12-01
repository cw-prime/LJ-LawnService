# Icon System Guide
## LJ Lawn Service Mobile App

This guide shows how to use the SVG icon system in the mobile app.

---

## Available Icons

### Navigation
- `icon-briefcase` - Jobs/Work
- `icon-file-text` - Invoices/Documents
- `icon-bar-chart` - Charts/Summary
- `icon-settings` - Settings
- `icon-home` - Home

### Actions
- `icon-map-pin` - Location
- `icon-navigation` - Navigate/Directions
- `icon-bell` - Notifications
- `icon-camera` - Take Photo
- `icon-check-circle` - Complete/Done
- `icon-send` - Send/Submit

### User/Contact
- `icon-user` - User/Profile
- `icon-phone` - Phone Call
- `icon-mail` - Email
- `icon-message-square` - SMS/Message

### Status
- `icon-clock` - Time
- `icon-calendar` - Date
- `icon-dollar-sign` - Money/Payment
- `icon-alert-circle` - Warning
- `icon-check` - Checkmark
- `icon-x` - Close/Cancel

### Utility
- `icon-chevron-right` - Next/Forward
- `icon-chevron-left` - Back
- `icon-info` - Information
- `icon-image` - Photo/Image
- `icon-trash` - Delete
- `icon-edit` - Edit

### Lawn Service Specific
- `icon-scissors` - Trimming/Cutting
- `icon-droplet` - Watering/Irrigation
- `icon-sun` - Weather/Outdoor
- `icon-package` - Service Package

### Security
- `icon-lock` - Password/Security
- `icon-at-sign` - Email
- `icon-log-out` - Sign Out

---

## Usage Examples

### 1. HTML Direct Usage

```html
<!-- Basic icon -->
<svg class="icon"><use href="#icon-phone"></use></svg>

<!-- Icon with size class -->
<svg class="icon icon-lg"><use href="#icon-camera"></use></svg>

<!-- Icon with color class -->
<svg class="icon icon-primary"><use href="#icon-check"></use></svg>
```

### 2. JavaScript Usage

```javascript
// Get icon HTML string
const iconHtml = Utils.icon('icon-phone', 'icon icon-md');

// Create icon element
const iconElement = Utils.createIcon('icon-camera', 'icon icon-lg');
document.body.appendChild(iconElement);
```

### 3. Input with Icon

```html
<div class="input-icon">
    <svg class="icon icon-md"><use href="#icon-at-sign"></use></svg>
    <input type="email" placeholder="Email">
</div>
```

### 4. Button with Icon

```html
<!-- Icon before text -->
<button class="btn btn-primary">
    <svg class="icon"><use href="#icon-send"></use></svg>
    Send Invoice
</button>

<!-- Icon-only button -->
<button class="btn-icon-only">
    <svg class="icon"><use href="#icon-edit"></use></svg>
</button>
```

### 5. Navigation Item

```html
<button class="nav-item active">
    <svg class="nav-icon"><use href="#icon-briefcase"></use></svg>
    <span>Jobs</span>
</button>
```

### 6. Status Badge

```html
<span class="status-icon status-completed">
    <svg class="icon"><use href="#icon-check-circle"></use></svg>
    Completed
</span>
```

### 7. Action Icons

```html
<div class="action-icons">
    <button class="action-icon action-icon-primary">
        <svg class="icon"><use href="#icon-phone"></use></svg>
    </button>
    <button class="action-icon">
        <svg class="icon"><use href="#icon-message-square"></use></svg>
    </button>
</div>
```

### 8. Icon List

```html
<ul class="icon-list">
    <li class="icon-list-item">
        <svg class="icon icon-primary"><use href="#icon-map-pin"></use></svg>
        <span>123 Main Street, St. Louis, MO</span>
    </li>
    <li class="icon-list-item">
        <svg class="icon icon-primary"><use href="#icon-phone"></use></svg>
        <span>(314) 555-1234</span>
    </li>
</ul>
```

### 9. Empty State

```html
<div class="empty-state">
    <svg class="icon"><use href="#icon-briefcase"></use></svg>
    <h3>No Jobs Today</h3>
    <p>Check back tomorrow</p>
</div>
```

### 10. Floating Action Button

```html
<button class="fab">
    <svg class="icon"><use href="#icon-camera"></use></svg>
</button>
```

---

## Icon Sizes

- `icon-xs` - 14px × 14px
- `icon-sm` - 18px × 18px
- `icon-md` - 24px × 24px (default)
- `icon-lg` - 32px × 32px
- `icon-xl` - 48px × 48px

```html
<svg class="icon icon-xs"><use href="#icon-check"></use></svg>
<svg class="icon icon-sm"><use href="#icon-check"></use></svg>
<svg class="icon icon-md"><use href="#icon-check"></use></svg>
<svg class="icon icon-lg"><use href="#icon-check"></use></svg>
<svg class="icon icon-xl"><use href="#icon-check"></use></svg>
```

---

## Icon Colors

- `icon-primary` - Green (#2e7d32)
- `icon-secondary` - Gray (#666)
- `icon-success` - Green (#4caf50)
- `icon-warning` - Orange (#ff9800)
- `icon-danger` - Red (#f44336)
- `icon-info` - Blue (#2196f3)
- `icon-white` - White
- `icon-muted` - Light Gray (#999)

```html
<svg class="icon icon-primary"><use href="#icon-check"></use></svg>
<svg class="icon icon-danger"><use href="#icon-alert-circle"></use></svg>
```

---

## Animations

### Spinning Icon
```html
<svg class="icon icon-spin"><use href="#icon-settings"></use></svg>
```

### Pulsing Icon
```html
<svg class="icon icon-pulse"><use href="#icon-bell"></use></svg>
```

---

## Common Patterns

### Job Card Actions
```html
<div class="action-icons">
    <button class="action-icon action-icon-primary" title="Navigate">
        <svg class="icon"><use href="#icon-navigation"></use></svg>
    </button>
    <button class="action-icon" title="Call Client">
        <svg class="icon"><use href="#icon-phone"></use></svg>
    </button>
    <button class="action-icon" title="Send Message">
        <svg class="icon"><use href="#icon-message-square"></use></svg>
    </button>
</div>
```

### Form Input Icons
```html
<!-- Email -->
<div class="input-icon">
    <svg class="icon icon-md"><use href="#icon-at-sign"></use></svg>
    <input type="email">
</div>

<!-- Password -->
<div class="input-icon">
    <svg class="icon icon-md"><use href="#icon-lock"></use></svg>
    <input type="password">
</div>

<!-- Phone -->
<div class="input-icon">
    <svg class="icon icon-md"><use href="#icon-phone"></use></svg>
    <input type="tel">
</div>
```

### Status Indicators
```html
<!-- Pending -->
<span class="status-icon status-pending">
    <svg class="icon"><use href="#icon-clock"></use></svg>
    Pending
</span>

<!-- In Progress -->
<span class="status-icon status-in-progress">
    <svg class="icon"><use href="#icon-clock"></use></svg>
    In Progress
</span>

<!-- Completed -->
<span class="status-icon status-completed">
    <svg class="icon"><use href="#icon-check-circle"></use></svg>
    Completed
</span>
```

---

## Best Practices

1. **Always use the icon utility classes** for consistent sizing and styling
2. **Use semantic icon names** that match the action (e.g., `icon-send` for sending)
3. **Add appropriate ARIA labels** for accessibility:
   ```html
   <button aria-label="Delete">
       <svg class="icon"><use href="#icon-trash"></use></svg>
   </button>
   ```
4. **Combine with text labels** when possible for clarity
5. **Use color classes** to indicate status or importance
6. **Keep icon sizes consistent** within the same context

---

## Need More Icons?

The icon system uses Feather Icons style. To add more icons:

1. Visit [Feather Icons](https://feathericons.com/)
2. Copy the SVG path data
3. Add to `icons.html` as a new `<symbol>`
4. Use with `<use href="#icon-name"></use>`
