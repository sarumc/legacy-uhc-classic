<?php

namespace uhc\game\scenarios\list;

use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\player\GameMode;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\UPlayer;

class CrippleScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::CRIPPLE;
    }

    public function getName() : string {
        return "Cripple";
    }

    public function getDescription() : string {
        return "Cripple";
    }

    public function onEntityDamage(EntityDamageEvent $event) : void {
        $player = $event->getEntity();

        if(!$player instanceof UPlayer) return;
        if($player->getGamemode() !== GameMode::SURVIVAL()) return;

        if($event->getCause() == EntityDamageEvent::CAUSE_FALL) {
            $player->getEffects()->add(new EffectInstance(VanillaEffects::SLOWNESS(), 20*90, 0, false));
        }
    }
}