<?php

namespace uhc\game\scenarios\list;

use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\listeners\custom\UPlayerDeathEvent;

class FastGatewayScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::FAST_GATEWAY;
    }

    public function getName() : string {
        return "Fast Gateway";
    }

    public function getDescription() : string {
        return "Fast Gateway";
    }

    public function onUPlayerDeath(UPlayerDeathEvent $event) : void {
        $event->getKiller()?->getEffects()->add(new EffectInstance(VanillaEffects::SPEED(), 20 * 60));
    }
}