# Reusable Elementor Tour Template Process

Use this process after the WooCommerce cart controls have been hidden and Bokun is the only booking path.

## One-Time Template Setup

1. Open Elementor Theme Builder.
2. Create a single product template for tours.
3. Keep the product gallery, title, short description, itinerary tabs, FAQ tabs, map, and reviews.
4. Add one HTML widget in the booking area for the Bokun widget code.
5. Save the template and assign it only to the tour product category.

## Adding A New Tour

1. Duplicate an existing tour product.
2. Replace the title, summary, gallery, itinerary, FAQ, duration, pickup notes, and included/excluded sections.
3. Paste the new Bokun widget code into the Elementor HTML booking widget.
4. Add or confirm the custom field:

```text
bokun_booking_enabled = yes
```

5. Preview the product page.
6. Confirm there is no WooCommerce add-to-cart button.
7. Confirm the Bokun widget is visible and opens the correct tour.
8. Publish.

## QA Checklist

- Product gallery loads.
- Itinerary and FAQ tabs still work.
- No WooCommerce cart or checkout button appears.
- Bokun widget is visible above the fold on desktop and mobile.
- Bokun widget points to the correct tour.
- Test booking flow reaches Bokun without redirect errors.

