/**
 * Copyright © 2025 Magento. All rights reserved.
 * See COPYING.txt for license details.
 */

define([
    'jquery',
    'underscore',
    'domReady!'
], function ($, _) {
    'use strict';

    return function (config) {
        var productListSelector = '.products.wrapper .products.list',
            productItemSelector = 'li.item.product',
            productLinkSelector = '.product-item-link',
            paginationSelector = '.pages-items',
            nextLinkSelector = '.pages-items .item.pages-item-next a.next',
            loadingIndicatorHtml = '<div class="infinite-scroll-loading" style="text-align: center; padding: 20px;"><span>Loading more products...</span></div>',
            loadingIndicator = $(loadingIndicatorHtml),
            isLoading = false,
            loadScheduled = false,
            observer,
            observerTarget,
            seenProducts = new Set();

        /**
         * Initialize infinite scroll
         */
        function init() {
            // Avoid duplicate initialization if template or JS runs twice
            if ($('#infinite-scroll-observer').length) {
                return;
            }

            // Check if product list and pagination exist
            if ($(productListSelector).length === 0 || $(paginationSelector).length === 0) {
                return;
            }

            // Seed deduplication set with existing products
            $(productListSelector).find(productItemSelector).each(function () {
                var key = getProductKey($(this));
                if (key) {
                    seenProducts.add(key);
                }
            });

            // Check if next page link exists
            if ($(nextLinkSelector).length === 0) {
                return;
            }

            // Hide the default pagination (top and bottom)
            $('.pages').hide();

            // Create observer target element
            observerTarget = $('<div id="infinite-scroll-observer"></div>');
            $(productListSelector).after(observerTarget);

            // Initialize intersection observer
            initIntersectionObserver();
        }

        /**
         * Initialize intersection observer
         */
        function initIntersectionObserver() {
            if ('IntersectionObserver' in window) {
                observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting && !isLoading && !loadScheduled) {
                            loadNextPage();
                        }
                    });
                }, {
                    rootMargin: '0px 0px 200px 0px' // Load next page when user is 200px from bottom
                });

                observer.observe(observerTarget[0]);
            } else {
                // Fallback for browsers that don't support IntersectionObserver
                $(window).on('scroll', _.debounce(function () {
                    if (!isLoading && !loadScheduled && isScrolledIntoView(observerTarget)) {
                        loadNextPage();
                    }
                }, 200));
            }
        }

        /**
         * Check if element is scrolled into view (fallback for browsers without IntersectionObserver)
         *
         * @param {jQuery} elem
         * @returns {boolean}
         */
        function isScrolledIntoView(elem) {
            var docViewTop = $(window).scrollTop(),
                docViewBottom = docViewTop + $(window).height(),
                elemTop = $(elem).offset().top;

            return elemTop <= docViewBottom + 200;
        }

        /**
         * Compute a product key for de-duplication
         * Prefer product link href; fallback to data-product-sku if present.
         * @param {jQuery} $item
         * @returns {string|null}
         */
        function getProductKey($item) {
            var href = $item.find(productLinkSelector).attr('href');
            if (href) {
                return href;
            }
            var sku = $item.attr('data-product-sku') || $item.data('product-sku');
            return sku ? String(sku) : null;
        }

        /**
         * Load next page via AJAX
         */
        function loadNextPage() {
            // Prefer the last pager's next link (usually bottom toolbar)
            var $nextLink = $(nextLinkSelector).last();
            var nextPageUrl = $nextLink.attr('href');

            if (!nextPageUrl || isLoading || loadScheduled) {
                return;
            }

            // Schedule this load immediately to avoid double-trigger in same event loop
            loadScheduled = true;
            isLoading = true;
            observerTarget.before(loadingIndicator);

            $.ajax({
                url: nextPageUrl,
                type: 'GET',
                dataType: 'html',
                success: function (response) {
                    var $response = $(response),
                        $newProductsAll = $response.find(productListSelector + ' ' + productItemSelector),
                        $newPagination = $response.find(paginationSelector);

                    // Filter out already seen products
                    var $newProducts = $();
                    $newProductsAll.each(function () {
                        var $item = $(this);
                        var key = getProductKey($item);
                        if (key && !seenProducts.has(key)) {
                            seenProducts.add(key);
                            $newProducts = $newProducts.add($item);
                        }
                    });

                    // Append new unique products
                    if ($newProducts.length) {
                        $(productListSelector).append($newProducts);

                        // Trigger Magento UI components initialization (e.g., swatches, priceBox, add-to-cart bindings)
                        $(productListSelector).trigger('contentUpdated');
                        $newProducts.trigger('contentUpdated');

                        // Ensure mage-init is applied to the newly inserted DOM
                        if (typeof require === 'function') {
                            try {
                                require(['mage/apply/main'], function (mage) {
                                    try {
                                        if (mage && typeof mage.applyFor === 'function') {
                                            mage.applyFor($newProducts);
                                        } else if (mage && typeof mage.apply === 'function') {
                                            mage.apply();
                                        }
                                    } catch (e1) {
                                        // noop
                                    }
                                });
                            } catch (e) {
                                // noop
                            }

                            // Explicitly initialize critical widgets on the new nodes
                            try {
                                require(['Magento_Catalog/js/catalog-add-to-cart'], function () {
                                    try {
                                        $newProducts.find('form[data-role=tocart-form]').catalogAddToCart();
                                    } catch (e2) {
                                        // noop
                                    }
                                });
                            } catch (e) {
                                // noop
                            }

                            try {
                                require(['Magento_Swatches/js/swatch-renderer'], function () {
                                    try {
                                        $newProducts.find('[data-role=swatch-options]').swatchRenderer();
                                    } catch (e3) {
                                        // noop
                                    }
                                });
                            } catch (e) {
                                // noop
                            }
                        }
                    }

                    // Update all paginations (top and bottom)
                    if ($newPagination.length) {
                        var newHtml = $('<div/>').append($newPagination.clone()).html();
                        $(paginationSelector).each(function () {
                            $(this).replaceWith(newHtml);
                        });
                        // Hide paginations again since infinite scroll is enabled
                        $('.pages').hide();
                    }

                    // Determine if there is still a next page after update
                    var hasNext = $(nextLinkSelector).length > 0;
                    if (!hasNext || !$newProducts.length) {
                        // Stop observing either when no next page or when no unique products were added
                        if (observer) {
                            observer.disconnect();
                        } else {
                            $(window).off('scroll');
                        }
                        observerTarget.remove();
                    }

                    loadingIndicator.remove();
                    isLoading = false;
                    loadScheduled = false;
                },
                error: function () {
                    loadingIndicator.remove();
                    isLoading = false;
                    loadScheduled = false;
                }
            });
        }

        // Initialize
        init();
    };
});
