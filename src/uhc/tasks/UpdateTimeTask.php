<?php

namespace uhc\tasks;

use pocketmine\scheduler\Task;
use uhc\game\Game;
use uhc\game\scenarios\ScenarioId;
use uhc\listeners\custom\NewDamageCycleEvent;
use uhc\listeners\custom\PvpEnabledEvent;

class UpdateTimeTask extends Task {

    public function onRun() : void {
        $game = Game::getInstance();

        if($game->hasStarted()) {
            if($game->getPvpTime()->equals($game->getDuration())) {
                (new PvpEnabledEvent($game->getPvpTime()))->call();
            }

            if($game->getScenarios()->getById(ScenarioId::DAMAGE_CYCLE)->isEnabled()) {
                if($game->getDuration()->getMinutes() % 5 == 0) {
                    (new NewDamageCycleEvent($game->getDamageCycle()))->call();
                }
            }

            $game->getDuration()->addSeconds(1);
            $game->getDuration()->update();
        }
    }
}