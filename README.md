# 📊 IT ROI Calculator

A generic, brandable WordPress plugin that adds an interactive IT ROI Calculator via shortcode. Any company can install it and set their own name, title, and contact URL from the Settings page — no code editing needed.

## Shortcode

```
[it_roi_calculator]
```

Works in Elementor (Shortcode widget or Text Editor widget), Classic Editor, and Gutenberg (Shortcode block).

## Calculators

| Tab | What it calculates |
|---|---|
| ☁️ Cloud Migration | On-prem vs cloud cost, utilization waste, 3-year ROI |
| 🛡️ Security | Annualized breach risk, downtime cost, security investment ROI |
| ⚡ Productivity & Automation | Manual task waste, ticket deflection, automation savings |
| 📦 SaaS Consolidation | License sprawl, shadow IT, consolidation savings |

## Customization (no code needed)

Go to **Settings → IT ROI Calculator** to set:

- **Company Name** — shown as eyebrow label (e.g. "Acme Corp")
- **Calculator Title** — main heading
- **Subtitle** — description line
- **CTA Button URL** — your contact page URL
- **CTA Button Text** — button label

## For developers — override via filter

```php
add_filter( 'it_roi_calculator_company_name', function() {
    return 'Your Company Name';
});
```

## Installation

1. Upload folder to `/wp-content/plugins/`
2. Activate via **Plugins → Installed Plugins**
3. Go to **Settings → IT ROI Calculator**
4. Enter your company name and contact URL
5. Add `[it_roi_calculator]` to any page

## Requirements

- WordPress 5.8+
- PHP 7.4+
- Works with Elementor, Divi, Classic Editor, Gutenberg

## Changelog

### v1.0.0
- Initial release — fully generic, no hardcoded brand names
- Settings page for company name, title, CTA URL & text
- 4 calculator tabs with live sliders
- Elementor p-tag injection fix
- Responsive mobile layout
- Developer filter hooks for code-based overrides
