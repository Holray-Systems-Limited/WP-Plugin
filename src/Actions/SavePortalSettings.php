<?php
namespace Holray\Plugin\Actions;

use Holray\Plugin\Plugin;
use Holray\Plugin\Util\Request;

class SavePortalSettings extends Action
{

    /**
     * The action name
     *
     * @var string
     */
    public $action = "save_portal_settings";

    /**
     * The base page url
     *
     * @var string
     */
    public $base_url = "/wp-admin/edit.php?post_type=holray_unit&page=holray-settings";

    /**
     * Handle the action
     *
     * @return void
     */
    public function handle() {
        if(Request::has("holray_portal_url")) {
            Plugin::setOption('holray_portal_url', Request::inputUrl('holray_portal_url', 'https://YOUR.holray.co.uk'));
        }


        return $this->redirect( $this->base_url . '&holray-message=api-success' );
    }
}
