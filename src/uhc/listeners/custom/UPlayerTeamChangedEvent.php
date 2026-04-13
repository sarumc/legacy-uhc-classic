<?php

namespace uhc\listeners\custom;

use pocketmine\event\Event;
use uhc\game\teams\Team;
use uhc\UPlayer;

class UPlayerTeamChangedEvent extends Event {

    private UPlayer $player;
    private Team $newTeam;

    public function __construct(UPlayer $player, Team $newTeam) {
        $this->player = $player;
        $this->newTeam = $newTeam;
    }

    public function getPlayer() : UPlayer {
        return $this->player;
    }

    public function getNewTeam() : Team {
        return $this->newTeam;
    }
}