<?php

namespace uhc\game\scenarios\list;

use pocketmine\entity\projectile\Arrow;
use pocketmine\event\entity\EntityDamageByChildEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\player\GameMode;
use pocketmine\utils\TextFormat;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\UPlayer;

class BowSeeScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::BOW_SEE;
    }

    public function getName() : string {
        return "Bow See";
    }

    public function getDescription() : string {
        return "Bow See";
    }

    public function onEntityDamageByChildEntity(EntityDamageByChildEntityEvent $event) : void {
        if($event->getCause() !== EntityDamageEvent::CAUSE_PROJECTILE) return;

        $target = $event->getEntity();
        $shooter = $event->getDamager();
        $projectile = $event->getChild();

        if(!$projectile instanceof Arrow) return;
        if(!$shooter instanceof UPlayer || !$target instanceof UPlayer) return;
        if($shooter->getUniqueId() === $target->getUniqueId()) return;
        if($shooter->getGamemode() !== GameMode::SURVIVAL() || $target->getGamemode() !== GameMode::SURVIVAL()) return;

        $shooter->sendMessage(TextFormat::GREEN . $target->getName() . " a " . $target->getHealth() - $event->getFinalDamage() . "pv.");
    }
}