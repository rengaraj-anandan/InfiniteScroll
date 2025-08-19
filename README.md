# Infinite Scroll Module

A Magento 2 module that adds robust, per-category infinite scroll to category product listings.

## Features

- Per-category enable/disable toggle in Admin (Display Settings tab)
- Loads additional products seamlessly as the user scrolls
- Hides default pagination while infinite scroll is enabled
- Ensures newly loaded items work like initial ones:
  - Swatches and configurable options render and function
  - Add to Cart, Wishlist, Compare actions are bound and clickable
  - priceBox and other Magento widgets re-initialize via contentUpdated and mage/apply
- Progressive enhancement: if JS fails or is disabled, normal pagination continues to work
- Uses IntersectionObserver with a scroll fallback (for older browsers)

## Requirements

- Magento 2.4.x
- Theme using standard product list markup (e.g., `.products.wrapper .products.list` with `li.item.product`)

## Installation

1. Copy the module to `app/code/Renga/InfiniteScroll`.
2. Enable the module:
   - `bin/magento module:enable Renga_InfiniteScroll`
3. Run setup upgrade:
   - `bin/magento setup:upgrade`
4. Clear caches:
   - `bin/magento cache:clean`
5. In production mode, deploy static content if needed:
   - `bin/magento setup:static-content:deploy -f`

## Configuration

1. Go to Admin > Catalog > Categories.
2. Select the desired category.
3. Open the "Display Settings" tab.
4. Set "Enable Infinite Scroll" to "Yes" and Save.
   - Note: Default is "No" (disabled) and can be set per store view.

![Alt text](images/config.png)

## How It Works

- The module adds a boolean attribute `enable_infinite_scroll` to categories and injects a JS component on the category page when the attribute is enabled.
- The component finds the bottom "Next" link, listens for scroll/viewport intersection, then loads the next page via AJAX, extracts unique product items, appends them to the current list, and replaces pagination while hiding it.
- After appending, it fires Magento's `contentUpdated` and re-applies `mage/apply` to initialize UI widgets on the new nodes (swatches, add-to-cart, etc.).
![Alt text](images/scroll.png)
![Alt text](images/default.png)

## Validation Checklist (Functional Testing)

Perform these steps on a category with multiple product pages:
- Enable infinite scroll for the category (Display Settings).
- Confirm pagination blocks are hidden when the page loads.
- Scroll down and verify exactly one AJAX request per new page load (no double-trigger).
- Confirm newly appended products are unique (no duplicates across scrolls).
- Confirm configurable options (swatches) are visible and functional on new items.
- Confirm Add to Cart, Wishlist, and Compare buttons work on new items.
- At the end of the catalog, confirm loading stops and no further requests are made.

## Troubleshooting

- Changes not visible or JS not loading:
  - `bin/magento cache:clean`
  - If in production mode: `bin/magento setup:static-content:deploy -f`
- Attribute not visible under Category > Display Settings:
  - Run `bin/magento setup:upgrade`
  - Clear caches; ensure you’re editing the correct store view.
- Custom themes:
  - If your theme uses non-standard product list selectors, adjust selectors in `view/frontend/web/js/infinite-scroll.js`: `productListSelector`, `productItemSelector`, etc.

## Notes

- The module avoids duplicate initialization and stops observing when the last page is reached or when no unique products are found.
- Works alongside layered navigation; pagination is updated after each load.

## Uninstall / Disable

- Disable the module: `bin/magento module:disable Renga_InfiniteScroll`
- Optional: remove attribute via custom script if you no longer need it (not required; the attribute is safe to keep).

# Infinite Scroll Module

A Magento 2 module that adds robust, per-category infinite scroll to category product listings.

## Features

- Per-category enable/disable toggle in Admin (Display Settings tab)
- Loads additional products seamlessly as the user scrolls
- Hides default pagination while infinite scroll is enabled
- Ensures newly loaded items work like initial ones:
  - Swatches and configurable options render and function
  - Add to Cart, Wishlist, Compare actions are bound and clickable
  - priceBox and other Magento widgets re-initialize via contentUpdated and mage/apply
- Progressive enhancement: if JS fails or is disabled, normal pagination continues to work
- Uses IntersectionObserver with a scroll fallback (for older browsers)


## Highlight: Enable Infinite Scroll for specific categories

You can turn on Infinite Scroll only for categories you choose.

Quick steps:
- Admin path: Catalog > Categories > [Choose Category] > Display Settings
- Toggle: Enable Infinite Scroll = Yes (Store View scope)
- Save the category
- If changes don’t show immediately: bin/magento cache:clean (and deploy static content in production mode)

Notes:
- The setting is per-category and per-store-view, so you can enable it for some categories while keeping others on normal pagination.
- When enabled, the module hides pagination for that category and loads more products as users scroll.

## Requirements

- Magento 2.4.x
- Theme using standard product list markup (e.g., `.products.wrapper .products.list` with `li.item.product`)

## Installation

1. Copy the module to `app/code/Renga/InfiniteScroll`.
2. Enable the module:
   - `bin/magento module:enable Renga_InfiniteScroll`
3. Run setup upgrade:
   - `bin/magento setup:upgrade`
4. Clear caches:
   - `bin/magento cache:clean`
5. In production mode, deploy static content if needed:
   - `bin/magento setup:static-content:deploy -f`

## Configuration

1. Go to Admin > Catalog > Categories.
2. Select the desired category.
3. Open the "Display Settings" tab.
4. Set "Enable Infinite Scroll" to "Yes" and Save.
   - Note: Default is "No" (disabled) and can be set per store view.

## How It Works

- The module adds a boolean attribute `enable_infinite_scroll` to categories and injects a JS component on the category page when the attribute is enabled.
- The component finds the bottom "Next" link, listens for scroll/viewport intersection, then loads the next page via AJAX, extracts unique product items, appends them to the current list, and replaces pagination while hiding it.
- After appending, it fires Magento's `contentUpdated` and re-applies `mage/apply` to initialize UI widgets on the new nodes (swatches, add-to-cart, etc.).

## Validation Checklist (Functional Testing)

Perform these steps on a category with multiple product pages:
- Enable infinite scroll for the category (Display Settings).
- Confirm pagination blocks are hidden when the page loads.
- Scroll down and verify exactly one AJAX request per new page load (no double-trigger).
- Confirm newly appended products are unique (no duplicates across scrolls).
- Confirm configurable options (swatches) are visible and functional on new items.
- Confirm Add to Cart, Wishlist, and Compare buttons work on new items.
- At the end of the catalog, confirm loading stops and no further requests are made.

## Troubleshooting

- Changes not visible or JS not loading:
  - `bin/magento cache:clean`
  - If in production mode: `bin/magento setup:static-content:deploy -f`
- Attribute not visible under Category > Display Settings:
  - Run `bin/magento setup:upgrade`
  - Clear caches; ensure you’re editing the correct store view.
- Custom themes:
  - If your theme uses non-standard product list selectors, adjust selectors in `view/frontend/web/js/infinite-scroll.js`: `productListSelector`, `productItemSelector`, etc.

## Notes

- The module avoids duplicate initialization and stops observing when the last page is reached or when no unique products are found.
- Works alongside layered navigation; pagination is updated after each load.

## Uninstall / Disable

- Disable the module: `bin/magento module:disable Renga_InfiniteScroll`
- Optional: remove attribute via custom script if you no longer need it (not required; the attribute is safe to keep).

---

## Compatibility

- Magento Open Source/Commerce 2.4.x
- Browsers: Modern browsers supporting IntersectionObserver. A debounced scroll fallback is included for older browsers.
- Themes: Works best with themes based on Luma/Blank markup for category lists. If your theme customizes product list structures, update the selectors in the JS as described below.

## Customization & Extensibility

- Selectors (edit `view/frontend/web/js/infinite-scroll.js`):
  - `productListSelector` (default: `.products.wrapper .products.list`)
  - `productItemSelector` (default: `li.item.product`)
  - `paginationSelector` (default: `.pages-items`)
  - `nextLinkSelector` (default: `.pages-items .item.pages-item-next a.next`)
- RequireJS mapping: `view/frontend/requirejs-config.js` maps `infiniteScroll` to `Renga_InfiniteScroll/js/infinite-scroll`.
- Initialization: The module is initialized via data-mage-init in `view/frontend/templates/infinite_scroll.phtml`.
- UI widgets reinitialization: After appending items, the script triggers `contentUpdated`, re-applies `mage/apply`, and initializes swatchRenderer and catalogAddToCart for new nodes to ensure swatches and buttons function.
- Styling: A minimal inline loading indicator is included. You can move this to theme CSS and style `.infinite-scroll-loading` as desired.

## Performance Notes

- Debounced scroll fallback limits handler execution on older browsers.
- Double-trigger prevention: Requests are scheduled and guarded to avoid duplicate AJAX calls.
- De-duplication: A Set of product keys (product URL or SKU) prevents duplicates being appended.

## Accessibility

- Pagination is hidden visually when infinite scroll is active. Consider providing a “Load More” alternative or a user preference if your project requires strict accessibility controls.
- Ensure focus states and keyboard interactions for newly inserted elements are consistent with your theme (contentUpdated reinitialization helps). 

## SEO Considerations

- Server-side pagination remains present in markup and URLs, preserving crawlability.
- Infinite scroll enhances UX; search engines can still access paginated pages via standard links.

## Known Limitations

- If a custom theme removes the bottom "Next" link or significantly alters pagination structure, you must adjust `nextLinkSelector` and possibly update `paginationSelector`.
- If layered navigation replaces product lists via AJAX without reloading the full page, ensure your theme re-renders pagination markup; otherwise the script may not find the next link after filters.

## FAQ

- Can I enable it store-view wise? Yes. The category attribute is Store View scoped.
- Does it work with configurable product swatches? Yes. Newly loaded items trigger swatch initialization automatically.
- Can I keep pagination visible? By design, pagination is hidden while infinite scroll is enabled. You can remove the `$('.pages').hide();` lines if you want both.

## Contributing / Support

- For enhancements or bug reports, follow your project’s contribution workflow. Typical areas: selector adjustments, loading indicator styling, or additional widget inits.

## License

- Follows the parent Magento project licensing within this repository.

## Version

- Module name: Renga_InfiniteScroll
- Status: Stable for Magento 2.4.x


---
