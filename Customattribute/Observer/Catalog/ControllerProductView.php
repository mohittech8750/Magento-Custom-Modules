<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Dotsquares\Customattribute\Observer\Catalog;

class ControllerProductView implements \Magento\Framework\Event\ObserverInterface
{

    /**
     * Execute observer
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return void
     */
    public function execute(
        \Magento\Framework\Event\Observer $observer
    ) {

        $product = $observer->getProduct();
        if($product){
            $brand = $product->getAttributeText('brandlogo');
            $jewellery_type = $product->getAttributeText('jewellery_type');
        // trates meta-description
       // if (!$product->getMetaDescription()) {
            $short = strlen($product->getName());
            if ($short < 45 ) {
                $short = "Buy " .$product->getName(). " @ £" .number_format((float)$product->getPrice(), 2, '.', ''). " from Niche Jewellery. Choose from a wide range of ".$brand.' '.$jewellery_type ."  Online in the UK.";
                $metaTitle = "Buy " .$product->getName()." Online in UK";
           } else { 
                $short = "Buy " .$product->getName(). " online @ £" .number_format((float)$product->getPrice(), 2, '.', ''). " from Niche Jewellery in the UK. ✔Free Delivery ✔Easy Returns.";
                $metaTitle = "Buy " .$product->getName(). " Online";
           }
           $product->setMetaTitle($metaTitle);
            $product->setMetaDescription($short);
        }

    }
}


