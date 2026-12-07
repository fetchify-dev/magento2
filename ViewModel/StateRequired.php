<?php
declare(strict_types=1);

namespace Fetchify\Fetchify\ViewModel;

use Magento\Directory\Helper\Data as DirectoryHelper;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class StateRequired implements ArgumentInterface
{
    public function __construct(
        private readonly DirectoryHelper $directoryHelper,
        private readonly Json $json
    ) {
    }

    public function getConfigJson(): string
    {
        return $this->json->serialize([
            'state_requiring_countries' => $this->directoryHelper->getCountriesWithStatesRequired(false),
        ]);
    }
}
