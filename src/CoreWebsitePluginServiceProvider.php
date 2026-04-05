<?php

namespace FleetQ\WebsitePluginCore;

use App\Providers\FleetPluginServiceProvider;
use FleetQ\PluginSdk\Contracts\FleetPlugin;

class CoreWebsitePluginServiceProvider extends FleetPluginServiceProvider
{
    protected function createPlugin(): FleetPlugin
    {
        return new CoreWebsitePlugin();
    }
}
