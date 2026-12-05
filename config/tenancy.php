<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Seat limits
    |--------------------------------------------------------------------------
    |
    | Chef/Owner employee seats come from the tenant's subscription plan.
    | Supplier organizations have a fixed employee seat cap (data only;
    | billing providers arrive later).
    |
    */

    'supplier_max_employees' => (int) env('AMIGOCHEF_SUPPLIER_MAX_EMPLOYEES', 2),

];
