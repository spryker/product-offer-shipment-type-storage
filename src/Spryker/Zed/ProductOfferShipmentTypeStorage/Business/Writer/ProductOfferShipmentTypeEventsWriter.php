<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferShipmentTypeStorage\Business\Writer;

use Orm\Zed\ProductOfferShipmentType\Persistence\Map\SpyProductOfferShipmentTypeTableMap;
use Spryker\Zed\ProductOfferShipmentTypeStorage\Business\Reader\ProductOfferShipmentTypeReaderInterface;
use Spryker\Zed\ProductOfferShipmentTypeStorage\Dependency\Facade\ProductOfferShipmentTypeStorageToEventBehaviorFacadeInterface;

class ProductOfferShipmentTypeEventsWriter implements ProductOfferShipmentTypeEventsWriterInterface
{
    public function __construct(
        protected ProductOfferShipmentTypeReaderInterface $productOfferShipmentTypeReader,
        protected ProductOfferShipmentTypeStorageToEventBehaviorFacadeInterface $eventBehaviorFacade,
        protected ProductOfferShipmentTypeStorageWriterInterface $productOfferShipmentTypeStorageWriter,
    ) {
    }

    /**
     * @param list<\Generated\Shared\Transfer\EventEntityTransfer> $eventEntityTransfers
     */
    public function writeProductOfferShipmentTypeStorageCollectionByProductOfferShipmentTypeEvents(array $eventEntityTransfers): void
    {
        $productOfferIds = $this->eventBehaviorFacade->getEventTransferForeignKeys(
            $eventEntityTransfers,
            SpyProductOfferShipmentTypeTableMap::COL_FK_PRODUCT_OFFER,
        );

        if ($productOfferIds !== []) {
            $this->productOfferShipmentTypeStorageWriter->writeProductOfferShipmentTypeStorageCollectionByProductOfferIds(
                array_unique($productOfferIds),
            );

            return;
        }

        $productOfferShipmentTypeIds = array_values(array_filter($this->eventBehaviorFacade->getEventTransferIds($eventEntityTransfers)));

        if ($productOfferShipmentTypeIds === []) {
            return;
        }

        $this->writeCollectionByProductOfferShipmentTypeIds($productOfferShipmentTypeIds);
    }

    /**
     * @param list<int> $productOfferShipmentTypeIds
     */
    protected function writeCollectionByProductOfferShipmentTypeIds(array $productOfferShipmentTypeIds): void
    {
        $productOfferShipmentTypeIterator = $this->productOfferShipmentTypeReader
            ->getProductOfferShipmentTypeIteratorByProductOfferShipmentTypeIds($productOfferShipmentTypeIds);

        foreach ($productOfferShipmentTypeIterator as $productOfferShipmentTypeTransfers) {
            $this->productOfferShipmentTypeStorageWriter->writeProductOfferShipmentTypeStorageCollection($productOfferShipmentTypeTransfers);
        }
    }
}
