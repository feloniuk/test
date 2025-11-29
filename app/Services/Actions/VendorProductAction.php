<?php

namespace App\Services\Actions;


class  VendorProductAction extends ProductAction
{


    /**
     * Update assigned routes and view file names
     * @return void
     */
    protected function updateRouteAndViews()
    {
        $this->routeAndViews['product.edit'] = 'vendor.product.edit';
    }
}
