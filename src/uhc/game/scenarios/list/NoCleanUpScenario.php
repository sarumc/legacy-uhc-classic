<?php

namespace uhc\game\scenarios\list;

use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\listeners\custom\UPlayerDeathEvent;

class NoCleanUpScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::NO_CLEAN_UP;
    }

    public function getName() : string {
        return "No Cleanup";
    }

    public function getDescription() : string {
        return "No Cleanup";
    }

    public function onUPlayerDeath(UPlayerDeathEvent $event) : void {
        $event->getKiller()?->setHealth($event->getKiller()->getMaxHealth() / 2);
    }
}