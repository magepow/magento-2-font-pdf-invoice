<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Magepow\CustomPdfFont\Model\Order\Pdf;

use Magento\Store\Model\ScopeInterface;

class Invoice extends \Magento\Sales\Model\Order\Pdf\Invoice
{

    /**
     * Set font as regular
     *
     * @param  \Zend_Pdf_Page $object
     * @param  int $size
     * @return \Zend_Pdf_Resource_Font
     */
    protected function _setFontRegular($object, $size = 7,$store = null)
    {   
        if (!$this->_scopeConfig->isSetFlag(
            'magepow_pdfinvoicefrontend/general/enabled',
            ScopeInterface::SCOPE_STORE,
            $store
        )) {
            return parent::_setFontRegular($object, $size);
        }

        $languageType = $this->_scopeConfig->getValue(
            'magepow_pdfinvoicefrontend/general/type',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $store
        );
        if ($languageType) {
            $font = \Zend_Pdf_Font::fontWithPath(
                $this->getData('font_path_resolver')->resolve($languageType)
            );
        }else{
            $font = \Zend_Pdf_Font::fontWithPath(
                $this->_rootDirectory->getAbsolutePath('lib/internal/GnuFreeFont/FreeSerif.ttf')
            );
        }
        $object->setFont($font, $size);
        return $font;
    }

}
