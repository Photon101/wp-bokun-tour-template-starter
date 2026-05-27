# WooCommerce Bokun Tour Template Starter

Small WordPress starter for tourism sites that use WooCommerce product pages for tour content but want Bokun to handle booking.

## What It Does

- Hides WooCommerce add-to-cart and checkout controls on selected tour products.
- Leaves product galleries, descriptions, tabs, FAQ sections, and Elementor layouts alone.
- Keeps Bokun widgets visible as the only booking path.
- Adds a repeatable setup checklist for building reusable Elementor tour templates.

This is intentionally narrow. It is not a full booking engine and it does not replace Bokun.

## Files

- `plugin/bokun-tour-template-controls.php` - drop-in WordPress plugin starter.
- `plugin/bokun-tour-template-controls.css` - defensive CSS for common WooCommerce cart controls.
- `docs/tour-template-process.md` - one-page owner workflow for adding future tours.

## Safe Rollout

1. Install on staging first.
2. Add the `bokun_booking_enabled` custom field with value `yes` to one test tour product.
3. Confirm the WooCommerce cart button disappears.
4. Confirm the Bokun widget still renders and submits correctly.
5. Roll out to remaining live tour products after testing.

## Custom Field Contract

The plugin only hides booking controls when this product meta is present:

```text
bokun_booking_enabled = yes
```

That keeps non-tour WooCommerce products untouched.

