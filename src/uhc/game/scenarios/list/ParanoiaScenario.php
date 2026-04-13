<?php

namespace uhc\game\scenarios\list;

use pocketmine\block\DiamondOre;
use pocketmine\block\GoldOre;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\player\PlayerItemConsumeEvent;
use pocketmine\item\GoldenApple;
use pocketmine\Server;
use pocketmine\world\Position;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\listeners\custom\UPlayerDeathEvent;

class ParanoiaScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::PARANOIA;
    }

    public function getName() : string {
        return "Paranoia";
    }

    public function getDescription() : string {
        return "Paranoia";
    }

    public function onUPlayerDeath(UPlayerDeathEvent $event) : void {
        if(($killer = $event->getKiller()) != null) {
            $player = $event->getPlayer();
            $this->broadcastAction($killer->getName() . " a tué " . $player->getName(), $player->getPosition());
        }
    }

    public function onPlayerItemConsume(PlayerItemConsumeEvent $event) : void {
        if(($item = $event->getItem()) instanceof GoldenApple) {
            $player = $event->getPlayer();
            $this->broadcastAction($player->getName() . " a mangé " . $item->getName(), $player->getPosition());
        }
    }

    public function onBlockBreak(BlockBreakEvent $event) : void {
        $block = $event->getBlock();

        if($block instanceof GoldOre || $block instanceof DiamondOre) {
            $player = $event->getPlayer();
            $this->broadcastAction($player->getName() . " a miné " . $block->getName(), $player->getPosition());
        }
    }

    private function broadcastAction(string $message, Position $position) : void {
        $coords = round($position->getX()) . ":" . round($position->getY()) . ":" . round($position->getZ());
        Server::getInstance()->broadcastMessage($message . " aux coordonnées " . $coords);
    }
}