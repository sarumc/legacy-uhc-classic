<?php

namespace uhc\game\scenarios\list;

use pocketmine\player\GameMode;
use uhc\game\Game;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\listeners\custom\PvpEnabledEvent;

class FinalHealScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::FINAL_HEAL;
    }

    public function getName() : string {
        return "Final Heal";
    }

    public function getDescription() : string {
        return "Final Heal";
    }

    public function onPvpEnabled(PvpEnabledEvent $event) : void {
        foreach(Game::getInstance()->getPlayers() as $player) {
            if($player->getGamemode() === GameMode::SURVIVAL) $player->setHealth($player->getMaxHealth());
        }
    }
}