<?php

namespace uhc\game\scenarios\list;

use pocketmine\block\DiamondOre;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\player\GameMode;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;

class BloodDiamondScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::BLOOD_DIAMOND;
    }

    public function getName() : string {
        return "Blood Diamond";
    }

    public function getDescription() : string {
        return "Blood Diamond";
    }

    public function onBlockBreak(BlockBreakEvent $event) : void {
        if($event->getPlayer()->getGamemode() !== GameMode::SURVIVAL()) return;
        if(!$event->getBlock() instanceof DiamondOre) return;

        $player = $event->getPlayer();
        $player->attack(new EntityDamageEvent($player, EntityDamageEvent::CAUSE_ENTITY_ATTACK, 1));
    }
}