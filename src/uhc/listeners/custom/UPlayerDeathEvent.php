<?php

namespace uhc\listeners\custom;

use pocketmine\event\Event;
use pocketmine\item\Item;
use uhc\UPlayer;

class UPlayerDeathEvent extends Event {

    private UPlayer $player;
    private ?UPlayer $killer;
    /**
     * @var Item[]
     */
    private array $drops;

    public function __construct(UPlayer $player, ?UPlayer $killer = null) {
        $this->player = $player;
        $this->killer = $killer;
        $this->drops = $player->getDrops();
    }

    public function getPlayer() : UPlayer {
        return $this->player;
    }

    public function getKiller() : ?UPlayer {
        return $this->killer;
    }

    public function getDrops() : array {
        return $this->drops;
    }

    /**
     * @param Item[] $drops
     * @return void
     */
    public function setDrops(array $drops) : void {
        $this->drops = $drops;
    }

    public function call() : void {
        foreach($this->drops as $drop) {
            $this->player->getWorld()->dropItem($this->player->getPosition(), $drop);
        }
    }
}