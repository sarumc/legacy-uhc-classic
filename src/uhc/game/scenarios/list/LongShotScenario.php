<?php

namespace uhc\game\scenarios\list;

use pocketmine\entity\projectile\Arrow;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\player\GameMode;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\UPlayer;

class LongShotScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::LONG_SHOT;
    }

    public function getName() : string {
        return "Long Shot";
    }

    public function getDescription() : string {
        return "Long Shot";
    }

    public function onEntityDamageByChildEntity(EntityDamageByChildEntityEvent $event) : void {
        $target = $event->getEntity();
        $shooter = $event->getDamager();
        $projectile = $event->getChild();

        if(!$projectile instanceof Arrow) return;
        if(!$shooter instanceof UPlayer || !$target instanceof UPlayer) return;
        if($shooter->getUniqueId() === $target->getUniqueId()) return;
        if(!$shooter->getGamemode() == GameMode::SURVIVAL() || !$target->getGamemode() == GameMode::SURVIVAL()) return;

        if($shooter->getPosition()->distance($target->getPosition()->asVector3()) > 75) {
            $shooter->setHealth($shooter->getHealth() + 1);
            $event->setBaseDamage($event->getFinalDamage() * 1.5);
        }
    }
}