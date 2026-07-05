<?php

namespace uhc\tasks;

use pocketmine\scheduler\Task;
use uhc\game\Game;

class BorderUpdateTask extends Task {

    public function onRun() : void {
        $game = Game::getInstance();

        // if($game->isOver()) $this->getHandler()->cancel();
        $game->getBorder()->shrink();
    }
}
