<?php

namespace uhc\game\scenarios\list;

use pocketmine\entity\projectile\Arrow;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\player\GameMode;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\UPlayer;

class BowSwapScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::BOW_SWAP;
    }

    public function getName() : string {
        return "Bow Swap";
    }

    public function getDescription() : string {
        return "Bow Swap";
    }

    public function onEntityDamageByChildEntity(EntityDamageByChildEntityEvent $event) : void {
        $target = $event->getEntity();
        $shooter = $event->getDamager();
        $projectile = $event->getChild();

        if(!$projectile instanceof Arrow) return;
        if(!$shooter instanceof UPlayer || !$target instanceof UPlayer) return;
        if($shooter->getUniqueId() === $target->getUniqueId()) return;
        if(!$shooter->getGamemode() == GameMode::SURVIVAL() || !$target->getGamemode() == GameMode::SURVIVAL()) return;

        $position = $target->getPosition();
        $target->teleport($shooter->getPosition());
        $shooter->teleport($position);
    }
}