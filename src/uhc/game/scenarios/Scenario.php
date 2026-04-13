<?php

namespace uhc\game\scenarios;

use pocketmine\event\HandlerListManager;
use pocketmine\event\Listener;
use pocketmine\Server;
use uhc\Main;

abstract class Scenario implements Listener {
    private bool $enabled = false;

    abstract public function getId() : ScenarioId;

    abstract public function getName() : string;

    abstract public function getDescription() : string;

    protected function register() : void {
        Server::getInstance()->getPluginManager()->registerEvents($this, Main::getInstance());
    }

    public function isEnabled() : bool {
        return $this->enabled;
    }

    public function enable() : void {
        $this->enabled = true;
        $this->register();
    }

    public function disable() : void {
        $this->enabled = false;
        HandlerListManager::global()->unregisterAll($this);
    }
}