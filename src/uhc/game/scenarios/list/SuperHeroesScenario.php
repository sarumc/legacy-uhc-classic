<?php

namespace uhc\game\scenarios\list;

use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\game\scenarios\utils\Power;
use uhc\listeners\custom\GameStartedEvent;

class SuperHeroesScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::SUPER_HERO;
    }

    public function getName() : string {
        return "Super Heroes";
    }

    public function getDescription() : string {
        return "Super Heroes";
    }

    public function onGameStarted(GameStartedEvent $event) : void {
        $game = $event->getGame();

        foreach($game->getPlayers() as $player) {
            $player->setPower(Power::newRandomInstance());
            $player->getPower()->apply($player);
        }
    }
}