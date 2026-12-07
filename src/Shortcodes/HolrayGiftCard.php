<?php

namespace Holray\Plugin\Shortcodes;

use Holray\Plugin\Plugin;
use Holray\Plugin\Services\LocationService;
use Holray\Plugin\Services\SearchResultsService;
use Holray\Plugin\Util\Cache;

class HolrayGiftCard extends Shortcode
{

    /**
     * The shortcode
     */
    public $shortcode = "holray_gift_card";


    /**
     * Render the shortcode
     *
     * @return string
     */
    public function render() {
        wp_enqueue_script('holray_giftcards_js');
        ob_start();
        $args = $this->getArgs();

        $portalUrl = Plugin::getOption("holray_portal_url", "");
        $amountOptions = explode(",", $args["options"]);
        include_once HOLRAY_UNITS_PATH . "src/views/shortcodes/gift-card.php";
        $contents = ob_get_clean();
        return $contents;
    }

    /**
     * Handle default args if they're not set
     */
    private function getArgs()
    {
        $args = $this->args;
        $defaults = [
            "options" => "100,200,500,1000"
        ];

        return array_merge($defaults, $args);
    }

}
