<?php

namespace uhc;

use pocketmine\plugin\PluginBase;
use uhc\listeners\GameListeners;
use uhc\listeners\PlayerListeners;
use uhc\listeners\ScenarioListeners;

class Main extends PluginBase {

    private static self $instance;

    public function onEnable() : void {
        self::$instance = $this;

        $events = [
            new PlayerListeners(),
            new ScenarioListeners(),
            new GameListeners()
        ];

        foreach($events as $event) {
            $this->getServer()->getPluginManager()->registerEvents($event, $this);
        }
    }

    public static function getInstance() : self {
        return self::$instance;
    }
}