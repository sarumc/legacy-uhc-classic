<?php

namespace uhc\game\scenarios\list;

use pocketmine\block\GoldOre;
use pocketmine\block\IronOre;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\EventPriority;
use pocketmine\item\VanillaItems;
use pocketmine\player\GameMode;
use pocketmine\Server;
use ReflectionException;
use uhc\game\Game;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\Main;

class CutCleanScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::CUT_CLEAN;
    }

    public function getName() : string {
        return "Cut Clean";
    }

    public function getDescription() : string {
        return "Cut Clean";
    }

    /**
     * @throws ReflectionException
     */
    protected function register() : void {
        Server::getInstance()->getPluginManager()->registerEvent(
            BlockBreakEvent::class,
            $this->onBlockBreak(...),
            EventPriority::NORMAL,
            Main::getInstance()
        );
    }

    public function onBlockBreak(BlockBreakEvent $event) : void {
        if($event->getPlayer()->getGamemode() !== GameMode::SURVIVAL()) return;

        $block = $event->getBlock();
        if(
            Game::getInstance()->getScenarios()->getById(ScenarioId::VEIN_MINER)->isEnabled() &&
            !$event->getItem()->equals(VanillaItems::AIR()) &&
            ($block instanceof IronOre || $block instanceof GoldOre)
        ) {
            $event->setDrops([]);
            return;
        }

        if($block instanceof IronOre) {
            $event->setDrops([VanillaItems::IRON_INGOT()]);
            $event->setXpDropAmount(1);
        } else if($block instanceof GoldOre) {
            $event->setDrops([VanillaItems::GOLD_INGOT()]);
            $event->setXpDropAmount(2);
        }
    }
}