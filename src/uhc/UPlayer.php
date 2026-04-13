<?php

namespace uhc;

use pocketmine\player\Player;
use uhc\game\scenarios\utils\Power;
use uhc\game\teams\Team;
use uhc\items\ConfigItem;
use uhc\libs\scoreboard\Scoreboard;
use uhc\listeners\custom\UPlayerDeathEvent;
use uhc\listeners\custom\UPlayerTeamChangedEvent;
use uhc\tasks\DisconnectTask;

class UPlayer extends Player {

    private ?Scoreboard $scoreboard = null;
    private ?Team $team = null;

    private ?DisconnectTask $disconnectTask = null;

    private ?Power $power = null;

    public function isOp() : bool {
        return $this->getServer()->isOp($this->getName());
    }
    public function isHost() : bool {
        return true;
    }

    public function sendHostInventory() : void {
        $this->getInventory()->clearAll();
        $this->getInventory()->setContents([
            4 => new ConfigItem()
        ]);
    }

    public function sendGuessInventory() : void {
        $this->getInventory()->clearAll();
        $this->getInventory()->setContents([

        ]);
    }

    public function getScoreboard() : ?Scoreboard {
        return $this->scoreboard;
    }

    public function setScoreboard(Scoreboard $scoreboard) : void {
        $this->scoreboard = $scoreboard;
    }

    public function removeScoreboard() : void {
        $this->scoreboard = null;
    }

    public function sendScoreboard() : void {
        if (!is_null($this->scoreboard)) {
            $this->scoreboard->sendToPlayer($this);
        }
    }

    public function getTeam() : ?Team {
        return $this->team;
    }

    public function setTeam(Team $team) : void {
        new UPlayerTeamChangedEvent($this, $team)->call();
    }

    public function resetTeam() : void {
        $this->team = null;
    }

    public function kill() : void {
        new UPlayerDeathEvent($this)->call();
    }

    public function disconnectFromGame() : void {
        Main::getInstance()->getScheduler()->scheduleDelayedTask(($task = new DisconnectTask($this)), 60*10*20);
        $this->disconnectTask = $task;
    }

    public function reconnectToGame() : void {
        $this->disconnectTask?->getHandler()->cancel();
        $this->disconnectTask = null;
    }

    public function getPower() : ?Power {
        return $this->power;
    }

    public function setPower(Power $power) : void {
        $this->power = $power;
    }
}