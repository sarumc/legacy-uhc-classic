<?php

namespace uhc\game\scenarios\list;

use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\player\GameMode;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;

class BloodEnchantScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::BLOOD_ENCHANT;
    }

    public function getName() : string {
        return "Blood Enchant";
    }

    public function getDescription() : string {
        return "Blood Enchant";
    }

    public function onPlayerInteract(PlayerInteractEvent $event) : void {
        if($event->getPlayer()->getGamemode() !== GameMode::SURVIVAL()) return;

        $player = $event->getPlayer();
        $player->attack(new EntityDamageEvent($player, EntityDamageEvent::CAUSE_ENTITY_ATTACK, 1));
    }
}