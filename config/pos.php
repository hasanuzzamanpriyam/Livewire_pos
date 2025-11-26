<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tax Rate
    |--------------------------------------------------------------------------
    |
    | The default tax rate applied to sales. This is expressed as a decimal.
    | For example, 0.15 represents a 15% tax rate.
    |
    */
    'tax_rate' => env('POS_TAX_RATE', 0.15),

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | The currency code used throughout the POS system for display purposes.
    |
    */
    'currency' => env('POS_CURRENCY', 'USD'),

    /*
    |--------------------------------------------------------------------------
    | Allow Negative Inventory
    |--------------------------------------------------------------------------
    |
    | Determines whether sales can proceed when inventory would go negative.
    | Set to true to allow overselling, false to prevent it.
    |
    */
    'allow_negative_inventory' => env('POS_ALLOW_NEGATIVE_INVENTORY', false),

    /*
    |--------------------------------------------------------------------------
    | Low Stock Threshold
    |--------------------------------------------------------------------------
    |
    | The quantity at which an item is considered low stock. This can be used
    | for notifications and warnings.
    |
    */
    'low_stock_threshold' => env('POS_LOW_STOCK_THRESHOLD', 10),

    /*
    |--------------------------------------------------------------------------
    | Maximum Discount Percentage
    |--------------------------------------------------------------------------
    |
    | The maximum discount percentage that can be applied to a sale.
    | Set to 100 to allow up to full discount.
    |
    */
    'max_discount_percentage' => env('POS_MAX_DISCOUNT_PERCENTAGE', 100),

    /*
    |--------------------------------------------------------------------------
    | Receipt Print Delay
    |--------------------------------------------------------------------------
    |
    | Delay in milliseconds before printing receipt (for browser print dialog).
    |
    */
    'receipt_print_delay' => env('POS_RECEIPT_PRINT_DELAY', 500),
];
