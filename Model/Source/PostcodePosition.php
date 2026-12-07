<?php

namespace Fetchify\Fetchify\Model\Source;

class PostcodePosition implements \Magento\Framework\Data\OptionSourceInterface
{
  /**
   * Returns the Auto-Complete postcode position options array
   *
   * @return array
   */
    public function toOptionArray(): array
    {
        return [
        ['value' => 'auto', 'label' => __('Automatic')],
        ['value' => 'start', 'label' => __('Before the address')],
        ['value' => 'end', 'label' => __('After the address')],
        ];
    }
}
